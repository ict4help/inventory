<!-- <img height="100" width="100" src="{{route('appLogo', 'logo.png')}}" class="mx-auto d-block" alt="Inventory"> -->
<?php
use App\Models\Setting as Setting;
?>
<?php
	if(Schema::hasTable('settings')){
		$imgheight = Setting::orderBy('id', 'asc')->value('imgheight');
		$imgwidth = Setting::orderBy('id', 'asc')->value('imgwidth');
	}else{}
?>
@if(Schema::hasTable('settings'))
<img height="{{$imgheight}}" width="{{$imgwidth}}" src="{{route('appLogo', 'logo.png')}}" class="mx-auto d-block" alt="Inventory">
@endif