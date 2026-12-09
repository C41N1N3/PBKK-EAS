<?php

namespace App\Controllers;

use App\Libraries\SpreadsheetExport;
use App\Services\OrderService;
use App\Services\PdfService;

class AdminOrderAndReportController extends BaseFoodController
{
    public function orders(): string
    {
        (new OrderService($this->db))->expireOverdueOrders();

        $status = trim((string) $this->request->getGet('status'));
        $builder = $this->db->table('orders o')
            ->select('o.*, u.name AS customer_name, u.email AS customer_email, p.payment_method, p.channel_name, p.status AS payment_status')
            ->join('users u', 'u.id = o.user_id')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->orderBy('o.created_at', 'DESC');

        if ($status !== '') {
            $builder->where('o.status', $status);
        }

        return view('admin/orders', $this->baseViewData('Kelola Pesanan - FOODORDER', [
            'orders'       => $builder->get()->getResultArray(),
            'filterStatus' => $status,
        ]));
    }

    public function updateOrderStatus(int $orderId)
    {
        $target = (string) $this->request->getPost('status');
        $res    = (new OrderService($this->db))->transitionStatus(
            $orderId,
            $target,
            (int) session()->get('user_id'),
            'admin',
            (string) ($this->request->getPost('note') ?? 'Diperbarui oleh Admin')
        );

        if (! $res['ok']) {
            return redirect()->to('/admin/orders')->with('error', $res['error']);
        }

        return redirect()->to('/admin/orders')->with('success', 'Status pesanan berhasil diubah.');
    }

    public function users(): string
    {
        $users = $this->db->table('users u')
            ->select('u.*, r.name AS role_name')
            ->join('roles r', 'r.id = u.role_id')
            ->orderBy('r.id', 'ASC')
            ->orderBy('u.name', 'ASC')
            ->get()
            ->getResultArray();

        $roles = $this->db->table('roles')->orderBy('id', 'ASC')->get()->getResultArray();

        return view('admin/users', $this->baseViewData('Manajemen Pengguna - FOODORDER', [
            'users' => $users,
            'roles' => $roles,
        ]));
    }

    public function storeUser()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role_id'  => 'required|integer',
            'password' => 'required|min_length[6]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/admin/users')->withInput()->with('errors', $this->validator->getErrors());
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insert([
            'role_id'       => (int) $this->request->getPost('role_id'),
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'         => trim((string) $this->request->getPost('phone')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT, ['cost' => 12]),
            'status'        => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        return redirect()->to('/admin/users')->with('success', 'Akun pengguna baru berhasil dibuat.');
    }

    public function toggleUserStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Akun yang sedang aktif tidak bisa dinonaktifkan.');
        }

        $u = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        if (! is_array($u)) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $this->db->table('users')->where('id', $id)->update([
            'status'     => (int) $u['status'] === 1 ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/users')->with('success', 'Status pengguna diperbarui.');
    }

    public function reports(): string
    {
        $filter = $this->readReportFilters();
        $rows   = $this->queryReportRows($filter);

        return view('admin/reports', $this->baseViewData('Laporan Penjualan - FOODORDER', [
            'rows'   => $rows,
            'filter' => $filter,
            'totals' => $this->summarizeReport($rows),
        ]));
    }

    public function reportPdf()
    {
        $filter = $this->readReportFilters();
        $rows   = $this->queryReportRows($filter);
        $pdf    = (new PdfService())->renderViewToPdf('pdf/report', [
            'rows'   => $rows,
            'filter' => $filter,
            'totals' => $this->summarizeReport($rows),
        ]);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="Laporan-Penjualan-FoodOrder.pdf"')
            ->setBody($pdf);
    }

    public function reportExcel()
    {
        $filter = $this->readReportFilters();
        $rows   = $this->queryReportRows($filter);

        return SpreadsheetExport::download($this->response, 'foodorder-laporan-' . date('Ymd-His') . '.xls', 'LAPORAN PENJUALAN FOODORDER', [
            ['title' => 'Kode Pesanan', 'key' => 'order_code'],
            ['title' => 'Pelanggan', 'key' => 'customer_name'],
            ['title' => 'Layanan', 'key' => 'order_type'],
            ['title' => 'Status Pesanan', 'key' => 'status'],
            ['title' => 'Metode Bayar', 'key' => 'channel_name'],
            ['title' => 'Status Bayar', 'key' => 'payment_status'],
            ['title' => 'Subtotal (Rp)', 'key' => 'subtotal', 'type' => 'number'],
            ['title' => 'Ongkir (Rp)', 'key' => 'delivery_fee', 'type' => 'number'],
            ['title' => 'Total (Rp)', 'key' => 'total_amount', 'type' => 'number'],
            ['title' => 'Tanggal', 'key' => 'created_at'],
        ], $rows);
    }

    private function readReportFilters(): array
    {
        return [
            'status' => trim((string) $this->request->getGet('status')),
            'from'   => trim((string) $this->request->getGet('from')),
            'to'     => trim((string) $this->request->getGet('to')),
        ];
    }

    private function queryReportRows(array $filter): array
    {
        $b = $this->db->table('orders o')
            ->select('o.*, u.name AS customer_name, u.email AS customer_email, p.payment_method, p.channel_name, p.status AS payment_status')
            ->join('users u', 'u.id = o.user_id')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->orderBy('o.created_at', 'DESC');

        if ($filter['status'] !== '') {
            $b->where('o.status', $filter['status']);
        }
        if ($filter['from'] !== '') {
            $b->where('DATE(o.created_at) >=', $filter['from']);
        }
        if ($filter['to'] !== '') {
            $b->where('DATE(o.created_at) <=', $filter['to']);
        }

        return $b->get()->getResultArray();
    }

    private function summarizeReport(array $rows): array
    {
        $rev  = 0;
        $paid = 0;
        foreach ($rows as $r) {
            if (($r['payment_status'] ?? '') === 'paid') {
                $paid++;
                $rev += (int) $r['total_amount'];
            }
        }

        return [
            'count'   => count($rows),
            'paid'    => $paid,
            'revenue' => $rev,
        ];
    }
}
