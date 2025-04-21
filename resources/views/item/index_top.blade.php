<div class="hstack gap-3 p-2">
	<form enctype="multipart/form-data" method="GET" action="{{ route('item.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('general.Active') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-success" value="{{ __('general.Active') }}"><span class="float-end">{{ $items_Active }}</span>
	</form>
	<div class="vr"></div>
	<form enctype="multipart/form-data" method="GET" action="{{ route('item.indexSelection') }}">
		@csrf
	<input type="text" hidden name="selection" value="{{ __('general.Inactive') }}" id="selection" class="form-control">
	<input type="submit" class="btn btn-sm text-danger" value="{{ __('general.Inactive') }}"><span class="float-end">{{ $items_Inactive }}</span>
	</form>
</div><hr>
