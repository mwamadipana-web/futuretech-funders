@if($crud->hasAccess('list'))
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="la la-download"></i> Export Data
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ request()->url() }}" id="export-filters-form">
            <!-- Preserve existing query parameters -->
            @foreach(request()->except(['date_from', 'date_to', 'search', 'sort_by', 'sort_direction', 'export_format']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            
            <div class="row">
                <!-- Date Range Filters -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_from">Date From:</label>
                        <input type="date" 
                               class="form-control" 
                               id="date_from" 
                               name="date_from" 
                               value="{{ request('date_from') }}"
                               placeholder="Start date">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_to">Date To:</label>
                        <input type="date" 
                               class="form-control" 
                               id="date_to" 
                               name="date_to" 
                               value="{{ request('date_to') }}"
                               placeholder="End date">
                    </div>
                </div>
            </div>
            
            <div class="row mt-3">
                <!-- Search Filter -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="search">Search:</label>
                        <input type="text" 
                               class="form-control" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search in name, email, title, description...">
                    </div>
                </div>
                
                <!-- Sort Options -->
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sort_by">Sort By:</label>
                                <select class="form-control" id="sort_by" name="sort_by">
                                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Created Date</option>
                                    <option value="updated_at" {{ request('sort_by') == 'updated_at' ? 'selected' : '' }}>Updated Date</option>
                                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Name</option>
                                    <option value="email" {{ request('sort_by') == 'email' ? 'selected' : '' }}>Email</option>
                                    <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sort_direction">Direction:</label>
                                <select class="form-control" id="sort_direction" name="sort_direction">
                                    <option value="desc" {{ request('sort_direction') == 'desc' ? 'selected' : '' }}>Descending</option>
                                    <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>Ascending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Export Format Selection -->
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="export_format">Export Format:</label>
                        <select class="form-control" id="export_format" name="export_format">
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="csv">CSV (.csv)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="export-btn">
                                <i class="la la-download"></i> Export Data
                            </button>
                            <button type="button" class="btn btn-secondary" id="clear-filters-btn">
                                <i class="la la-times"></i> Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Date Presets -->
            <div class="row mt-3">
                <div class="col-12">
                    <label class="form-label">Quick Date Presets:</label>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="today">Today</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="yesterday">Yesterday</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="last7days">Last 7 Days</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="last30days">Last 30 Days</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="thisMonth">This Month</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="lastMonth">Last Month</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-preset="thisYear">This Year</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quick date presets
    document.querySelectorAll('[data-preset]').forEach(button => {
        button.addEventListener('click', function() {
            const preset = this.dataset.preset;
            const today = new Date();
            let dateFrom, dateTo;
            
            switch(preset) {
                case 'today':
                    dateFrom = dateTo = today.toISOString().split('T')[0];
                    break;
                case 'yesterday':
                    const yesterday = new Date(today);
                    yesterday.setDate(yesterday.getDate() - 1);
                    dateFrom = dateTo = yesterday.toISOString().split('T')[0];
                    break;
                case 'last7days':
                    const last7Days = new Date(today);
                    last7Days.setDate(last7Days.getDate() - 7);
                    dateFrom = last7Days.toISOString().split('T')[0];
                    dateTo = today.toISOString().split('T')[0];
                    break;
                case 'last30days':
                    const last30Days = new Date(today);
                    last30Days.setDate(last30Days.getDate() - 30);
                    dateFrom = last30Days.toISOString().split('T')[0];
                    dateTo = today.toISOString().split('T')[0];
                    break;
                case 'thisMonth':
                    dateFrom = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
                    dateTo = today.toISOString().split('T')[0];
                    break;
                case 'lastMonth':
                    const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    dateFrom = lastMonth.toISOString().split('T')[0];
                    dateTo = new Date(today.getFullYear(), today.getMonth(), 0).toISOString().split('T')[0];
                    break;
                case 'thisYear':
                    dateFrom = new Date(today.getFullYear(), 0, 1).toISOString().split('T')[0];
                    dateTo = today.toISOString().split('T')[0];
                    break;
            }
            
            document.getElementById('date_from').value = dateFrom;
            document.getElementById('date_to').value = dateTo;
        });
    });
    
    // Clear filters
    document.getElementById('clear-filters-btn').addEventListener('click', function() {
        document.getElementById('date_from').value = '';
        document.getElementById('date_to').value = '';
        document.getElementById('search').value = '';
        document.getElementById('sort_by').value = 'created_at';
        document.getElementById('sort_direction').value = 'desc';
        document.getElementById('export_format').value = 'excel';
    });
    
    // Export form submission
    document.getElementById('export-filters-form').addEventListener('submit', function(e) {
        const exportFormat = document.getElementById('export_format').value;
        const currentUrl = new URL(window.location.href);
        
        // Add export format to URL
        currentUrl.searchParams.set('export_format', exportFormat);
        
        // Redirect to export endpoint
        if (exportFormat === 'excel') {
            currentUrl.pathname = currentUrl.pathname + '/export/excel';
        } else if (exportFormat === 'csv') {
            currentUrl.pathname = currentUrl.pathname + '/export/csv';
        }
        
        window.location.href = currentUrl.toString();
        e.preventDefault();
    });
});
</script>
@endif


