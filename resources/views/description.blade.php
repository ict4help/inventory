@extends('layouts.app')

@section('content')

<title>{{ __('general.Documentation') }}</title>

<div class="container p-4">

    <strong>Manage items, allocate resources, and monitor them in real time with our intuitive Inventory.</strong>
    <ul>
        <li>Build on Laravel 12 Framework, PHP 8.2.26 and MySQL 9.1.0</li>
        <li>Full Source Code Included</li>
        <li>Credentials to log in - admin@admin.com/admin123456 | user@admin.com/user123456)</li>
        <li><a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a></li>
        <li><a href="https://inventorydemo.allinsidemarket.eu/documentation" target="_blank">Documentation</a></li>
        <!-- <li><a href="" target="_blank">Video Documentation</a></li> -->
    </ul>

    <hr>

    <h3>Demo</h3>

    <p>
        <a href="{{url('https://inventorydemo.allinsidemarket.eu')}}" target="_blank">https://inventorydemo.allinsidemarket.eu</a>
    </p>

    <h3>Documentation</h3>

    <p>
        <a href="{{url('documentation')}}" target="_blank">https://inventorydemo.allinsidemarket.eu/documentation</a>

    <h3>Features</h3>
    <hr>
    <ul>
        <li><strong>Home</strong> – Provides an overview of your items inventory and key metrics in a user-friendly interface.</li>
        <li><strong>Settings</strong> – Allows admin to customize system preferences.</li>
        <li><strong>Products</strong> – Manage your products name, location, stoc, group and much more.</li>
        <li><strong>Locations</strong> – Locate your items base on the location area.</li>
        <li><strong>Groups</strong> – Arrange your items on groups.</li>
        <li><strong>Units</strong> – Setup your items on units.</li>
        <li><strong>Company</strong> – Provide details of your company.</li>
        <li><strong>Labels</strong> – Create a label template for printing base on paddings, margins...</li>
        <li><strong>Print Label</strong> – Create a template of your label based on item and label selection.</li>
        <li><strong>Users</strong> – Setup user details and roles.</li>
        <li><strong>UsersAction</strong> – Overview of user activity.</li>
        <li><strong>Email Cron Job</strong> – Setup the Cron Job to Alert if an Item is below QTY Alert.</li>
    </ul>

    <hr>

    <h3><strong data-start="75" data-end="95">Important Notice</strong></h3><p data-start="99" data-end="545">✔ We highly recommend reviewing the demo before completing your purchase.<br data-start="172" data-end="175">✔ Due to the nature of digital products, refunds are not possible after download.<br data-start="256" data-end="259">✔ Need assistance? Contact us at <strong data-start="292" data-end="351"><a data-start="294" data-end="349" rel="noopener">https://helpdesk.allinsidemarket.eu</a></strong> with your purchase key.<br data-start="375" data-end="378">✔ Support inquiries may take up to <strong data-start="493" data-end="505">48 hours</strong> due time zone differences.</p>

    <!-- <p>Please check our video on <a href="" target="_blank">VIDEO</a></p> -->
    <p>Check the demo on <a href="https://inventorydemo.allinsidemarket.eu" target="_blank">DEMO</a></p>
    <p>You can thank to <a href="https://allinsidemarket.eu" target="_blank">Allinside Market Codes</a></p>
    <p>You can buy me a coffee <a href="https://buymeacoffee.com/allinside/extras" target="_blank">Allinside</a></p><a href="https://buymeacoffee.com/allinside/extras" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;" ></a>

</div>
@stop