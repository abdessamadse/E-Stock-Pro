
<?php
require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/StockManager.php';
require_once __DIR__ . '/../../config/database.php';

class ExportController extends Controller
{
    public function exporter(): void
    {
        $this->requireLogin();

        $db = ConnexionBDD::getInstance();
        $stockManager = new StockManager($db);

        $filename = 'inventaire_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF";

        $output = fopen('php://output', 'w');

        $stockManager->exporterStockCSV($output);

        fclose($output);
        exit;
    }
}
