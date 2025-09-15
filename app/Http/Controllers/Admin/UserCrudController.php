<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Traits\ExportableTrait;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Http\Request;

/**
 * Class UserCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class UserCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use ExportableTrait;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\User::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/user');
        CRUD::setEntityNameStrings('user', 'users');

        // Add export button to the list view
        CRUD::addButton('top', 'export', 'view', 'vendor.backpack.crud.export_filters', 'end');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('id');
        CRUD::column('name');
        CRUD::column('email');
        CRUD::column('email_verified_at');
        CRUD::column('created_at');
        CRUD::column('updated_at');
    }

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::field('name');
        CRUD::field('email');
        CRUD::field('password')->type('password');
    }

    /**
     * Define what happens when the Update operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    /**
     * Define what happens when the Show operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-show
     * @return void
     */
    protected function setupShowOperation()
    {
        CRUD::column('id');
        CRUD::column('name');
        CRUD::column('email');
        CRUD::column('email_verified_at');
        CRUD::column('created_at');
        CRUD::column('updated_at');
    }

    /**
     * Get searchable fields for users
     */
    protected function getSearchableFields()
    {
        return ['name', 'email'];
    }

    /**
     * Get export headers for users
     */
    protected function getExportHeaders()
    {
        return [
            'A' => 'ID',
            'B' => 'Name',
            'C' => 'Email',
            'D' => 'Email Verified At',
            'E' => 'Created At',
            'F' => 'Updated At'
        ];
    }

    /**
     * Add export row data for users
     */
    protected function addExportRow($sheet, $item, $row)
    {
        $sheet->setCellValue('A' . $row, $item->id);
        $sheet->setCellValue('B' . $row, $item->name);
        $sheet->setCellValue('C' . $row, $item->email);
        $sheet->setCellValue('D' . $row, $item->email_verified_at ? $item->email_verified_at->format('Y-m-d H:i:s') : '');
        $sheet->setCellValue('E' . $row, $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '');
        $sheet->setCellValue('F' . $row, $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : '');
    }

    /**
     * Get export row data for CSV
     */
    protected function getExportRowData($item)
    {
        return [
            $item->id,
            $item->name,
            $item->email,
            $item->email_verified_at ? $item->email_verified_at->format('Y-m-d H:i:s') : '',
            $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '',
            $item->updated_at ? $item->updated_at->format('Y-m-d H:i:s') : ''
        ];
    }

    /**
     * Apply custom filters for users
     */
    protected function applyCustomFilters($query, Request $request)
    {
        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        
        if ($request->filled('email')) {
            $query->where('email', 'LIKE', '%' . $request->email . '%');
        }
    }
}
