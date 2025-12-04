<div class="card p-4 mb-4 border-left-success">
    <div class="h4 p-2 text-success text-center border-bottom border-danger">Artisan Commands</div>
    <div class="row">
        <div class="col-sm-6 col-md-2 mb-2">
            <form action="{{ route('cacheclear') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label class="input-group mb-2" for="cacheClear">Cache & Lang Cache Clear:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>
        </div>
        <div class="col-sm-6 col-md-2 mb-2">
            <form action="{{ route('configclear') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label class="input-group mb-2" for="configClear">Config Clear:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>
        </div>
        <div class="col-sm-6 col-md-2 mb-2">
            <form action="{{ route('viewclear') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label class="input-group mb-2" for="configClear">Views Clear:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>
        </div>
        <div class="col-sm-6 col-md-2 mb-2">
            <form action="{{ route('composer-dump-autoload') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label class="input-group mb-2" for="composerDumpAutoload">Dump-Autoload:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>
        </div>
        <div class="col-sm-6 col-md-2 mb-2">
            <form action="{{ route('routeclear') }}" method="post" enctype="multipart/form-data">
                @csrf
                <label class="input-group mb-2" for="routeClear">Route Clear:</label>
                <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
            </form>
        </div>
        <div class="col-sm-6 col-md-2 mb-2">
            <form action="{{ route('keygenerate') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="input-group">
                <label class="input-group mb-2" for="keyGenerate">Key Generate:</label>
                <button type="submit" class="btn btn-sm btn-success form-control rounded" style="height: 28px;">Action</button>
                <span><i class="btn bi bi-exclamation-circle float-end" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Keygenerate_Information') }}"></i></span>
                </div>                              
            </form>
        </div>
    </div>
</div>