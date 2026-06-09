<?php
namespace controllers;

use core\Controller;
use models\User;
use models\Order;

class ExportController extends Controller
{
    public function ordersAction(): void
    {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        $orders = Order::getAll();

        $format = $_GET['format'] ?? 'csv';

        if ($format === 'csv') {
            $this->exportCsv($orders);
        } else {
            $this->exportCsv($orders);
        }
    }

    private function exportCsv(array $orders): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="orders_' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        // BOM for Excel UTF-8
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($out, ['ID', 'Product ID', 'User ID', 'Quantity', 'Order Date', 'Status'], ';');

        foreach ($orders as $o) {
            fputcsv($out, [
                $o['id'],
                $o['product_id'],
                $o['user_id'],
                $o['quantity'],
                $o['order_date'],
                $o['status'] ?? 'new',
            ], ';');
        }

        fclose($out);
        exit();
    }

    /**
     * Export user's own orders.
     */
    public function myOrdersAction(): void
    {
        if (!User::IsUserAuthenticated()) {
            header('Location: /user/login');
            exit();
        }
        $userId = (int)$_SESSION['user']['id'];
        $orders = Order::getByUserId($userId);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="my_orders_' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($out, ['ID', 'Товар', 'Бренд', 'Ціна', 'Кількість', 'Дата', 'Статус'], ';');

        foreach ($orders as $o) {
            fputcsv($out, [
                $o['id'],
                $o['product_name'] ?? '',
                $o['product_brand'] ?? '',
                $o['product_price'] ?? '',
                $o['quantity'],
                $o['order_date'],
                $o['status'] ?? 'new',
            ], ';');
        }

        fclose($out);
        exit();
    }
}
