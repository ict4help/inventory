<div class="card shadow p-4 mb-4 border-left-success">
    <div class="h4 p-2 text-success text-center border-bottom border-danger">Artisan Commands</div>
    <div class="row">
        <div class="col-md-12 mb-2">
            <form action="{{ route('cacheclear') }}" method="post" enctype="multipart/form-data" class="no-change-detection">
                @csrf
                <label class="input-group mb-2" for="cacheClear">Cache & Lang Cache Clear :</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>

            <form action="{{ route('configclear') }}" method="post" enctype="multipart/form-data" class="no-change-detection">
                @csrf
                <label class="input-group mb-2" for="configClear">Config Clear:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>

            <form action="{{ route('viewclear') }}" method="post" enctype="multipart/form-data" class="no-change-detection">
                @csrf
                <label class="input-group mb-2" for="configClear">Views Clear:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>

            <form action="{{ route('composer-dump-autoload') }}" method="post" enctype="multipart/form-data" class="no-change-detection">
                @csrf
                <label class="input-group mb-2" for="composerDumpAutoload">Dump-Autoload:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>

            <form action="{{ route('routeclear') }}" method="post" enctype="multipart/form-data" class="no-change-detection">
                @csrf
                <label class="input-group mb-2" for="routeClear">Route Clear:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>

            <form action="{{ route('keygenerate') }}" method="post" enctype="multipart/form-data" class="no-change-detection">
                @csrf
                <div class="input-group">
                    <label class="input-group mb-2" for="keyGenerate">Key Generate:</label>
                    <button type="submit" class="btn btn-sm btn-success form-control rounded" style="height: 28px;">Action</button>
                    <span><i class="btn bi bi-exclamation-circle float-end" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('After generating the key you will be logged out.') }}"></i></span>
                </div>                              
            </form>
        </div>
    </div>
</div>