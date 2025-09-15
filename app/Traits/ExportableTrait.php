<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

trait ExportableTrait
{
    /**
     * Export data to Excel with advanced filtering
     */
    public function exportToExcel(Request $request)
    {
        try {
            // Get filtered data
            $data = $this->getFilteredData($request);
            
            // Create spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Set title
            $sheet->setCellValue('A1', $this->getExportTitle());
            $sheet->mergeCells('A1:' . $this->getLastColumn() . '1');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            // Set export info
            $sheet->setCellValue('A2', 'Exported on: ' . now()->format('F d, Y \a\t g:i A'));
            $sheet->setCellValue('A3', 'Total Records: ' . $data->count());
            $sheet->mergeCells('A3:' . $this->getLastColumn() . '3');
            
            // Set headers
            $headers = $this->getExportHeaders();
            $headerRow = 5;
            foreach ($headers as $col => $header) {
                $sheet->setCellValue($col . $headerRow, $header);
                $sheet->getStyle($col . $headerRow)->getFont()->setBold(true);
                $sheet->getStyle($col . $headerRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E5E7EB');
            }
            
            // Add data
            $dataRow = $headerRow + 1;
            foreach ($data as $item) {
                $this->addExportRow($sheet, $item, $dataRow);
                $dataRow++;
            }
            
            // Auto-size columns
            foreach (range('A', $this->getLastColumn()) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            // Add borders
            $this->addBorders($sheet, $headerRow, $dataRow - 1);
            
            // Generate filename
            $filename = $this->getExportFilename($request);
            
            // Create exports directory if it doesn't exist
            $exportPath = storage_path('app/exports');
            if (!file_exists($exportPath)) {
                mkdir($exportPath, 0755, true);
            }
            
            // Save file directly to storage/app/exports
            $filepath = $exportPath . '/' . $filename;
            $writer = new Xlsx($spreadsheet);
            $writer->save($filepath);
            
            // Return download response
            return response()->download($filepath, $filename)->deleteFileAfterSend();
            
        } catch (\Exception $e) {
            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Export data to CSV
     */
    public function exportToCsv(Request $request)
    {
        try {
            $data = $this->getFilteredData($request);
            $filename = $this->getExportFilename($request, 'csv');
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];
            
            $callback = function() use ($data) {
                $file = fopen('php://output', 'w');
                
                // Add headers
                fputcsv($file, array_values($this->getExportHeaders()));
                
                // Add data
                foreach ($data as $item) {
                    fputcsv($file, $this->getExportRowData($item));
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
            
        } catch (\Exception $e) {
            return back()->with('error', 'CSV Export failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Get filtered data based on request parameters
     */
    protected function getFilteredData(Request $request)
    {
        $query = $this->getBaseQuery();
        
        // Apply date filters
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }
        
        // Apply custom filters
        $this->applyCustomFilters($query, $request);
        
        // Apply search
        if ($request->filled('search')) {
            $this->applySearch($query, $request->search);
        }
        
        // Apply sorting
        if ($request->filled('sort_by') && $request->filled('sort_direction')) {
            $query->orderBy($request->sort_by, $request->sort_direction);
        }
        
        return $query->get();
    }
    
    /**
     * Get base query for the model
     */
    protected function getBaseQuery()
    {
        // Get the model from the controller's crud property
        if (isset($this->crud) && isset($this->crud->model)) {
            return $this->crud->model::query();
        }
        
        // Fallback: try to get model from controller property
        if (isset($this->model)) {
            return $this->model::query();
        }
        
        // Last resort: try to determine model from controller class name
        $controllerName = class_basename($this);
        $modelName = str_replace('CrudController', '', $controllerName);
        $fullModelName = 'App\\Models\\' . $modelName;
        
        if (class_exists($fullModelName)) {
            return $fullModelName::query();
        }
        
        throw new \Exception('Could not determine model for export');
    }
    
    /**
     * Apply custom filters specific to each model
     */
    protected function applyCustomFilters($query, Request $request)
    {
        // This method should be overridden in each controller
        // Default implementation does nothing
    }
    
    /**
     * Apply search to the query
     */
    protected function applySearch($query, $searchTerm)
    {
        $searchableFields = $this->getSearchableFields();
        
        if (!empty($searchableFields)) {
            $query->where(function($q) use ($searchableFields, $searchTerm) {
                foreach ($searchableFields as $field) {
                    $q->orWhere($field, 'LIKE', '%' . $searchTerm . '%');
                }
            });
        }
    }
    
    /**
     * Get searchable fields for the model
     */
    protected function getSearchableFields()
    {
        // This method should be overridden in each controller
        return ['name', 'email'];
    }
    
    /**
     * Get export headers for the model
     */
    protected function getExportHeaders()
    {
        // This method should be overridden in each controller
        return [
            'A' => 'ID',
            'B' => 'Name',
            'C' => 'Email',
            'D' => 'Created At',
            'E' => 'Updated At'
        ];
    }
    
    /**
     * Get last column letter
     */
    protected function getLastColumn()
    {
        $headers = $this->getExportHeaders();
        return array_key_last($headers);
    }
    
    /**
     * Add export row data
     */
    protected function addExportRow($sheet, $item, $row)
    {
        // This method should be overridden in each controller
        $sheet->setCellValue('A' . $row, $item->id ?? '');
        $sheet->setCellValue('B' . $row, $item->name ?? $item->title ?? '');
        $sheet->setCellValue('C' . $row, $item->email ?? '');
        $sheet->setCellValue('D' . $row, $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '');
        $sheet->setCellValue('E' . $row, $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '');
    }
    
    /**
     * Get export row data for CSV
     */
    protected function getExportRowData($item)
    {
        // This method should be overridden in each controller
        return [
            $item->id ?? '',
            $item->name ?? $item->title ?? '',
            $item->email ?? '',
            $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '',
            $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : ''
        ];
    }
    
    /**
     * Add borders to spreadsheet
     */
    protected function addBorders($sheet, $startRow, $endRow)
    {
        $lastCol = $this->getLastColumn();
        
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];
        
        $sheet->getStyle('A' . $startRow . ':' . $lastCol . $endRow)->applyFromArray($styleArray);
    }
    
    /**
     * Get export title
     */
    protected function getExportTitle()
    {
        $modelName = class_basename($this->getBaseQuery()->getModel());
        return $modelName . ' Data Export';
    }
    
    /**
     * Get export filename
     */
    protected function getExportFilename(Request $request, $extension = 'xlsx')
    {
        $modelName = strtolower(class_basename($this->getBaseQuery()->getModel()));
        $date = now()->format('Y-m-d_H-i-s');
        $filters = $this->getFilterSuffix($request);
        
        return "{$modelName}_export_{$date}{$filters}.{$extension}";
    }
    
    /**
     * Get filter suffix for filename
     */
    protected function getFilterSuffix(Request $request)
    {
        $suffix = '';
        
        if ($request->filled('date_from')) {
            $suffix .= '_from_' . Carbon::parse($request->date_from)->format('Y-m-d');
        }
        
        if ($request->filled('date_to')) {
            $suffix .= '_to_' . Carbon::parse($request->date_to)->format('Y-m-d');
        }
        
        if ($request->filled('search')) {
            $suffix .= '_search_' . substr($request->search, 0, 20);
        }
        
        return $suffix;
    }
}
