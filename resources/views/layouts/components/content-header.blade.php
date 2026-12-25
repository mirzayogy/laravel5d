{{-- $title: judul halaman. $parent (opsional): [label, url] halaman induk. --}}
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">{{ $title }}</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        @isset($parent)
                            <li class="breadcrumb-item"><a href="{{ $parent[1] }}">{{ $parent[0] }}</a></li>
                        @endisset
                        <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
