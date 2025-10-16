<?php
use App\Models\Item;
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript">
    // Chart.js Example: Item Count by Location
    var ctx = document.getElementById('itemsChart').getContext('2d');
    var itemsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($itemlocations->pluck('itemlocation_name')),
            datasets: [{
                label: '{{ __('general.Items') }}',
                data: @json($itemlocations->map(function($location) {
                    return Item::where('location_id', $location->id)->count();
                })),
                // backgroundColor: 'rgba(54, 162, 235, 0.6)',
                backgroundColor: [
                    '#FF6384', // Red
                    '#36A2EB', // Blue
                    '#FFCE56', // Yellow
                    '#4BC0C0', // Teal
                    '#9966FF', // Purple
                    '#FF9F40', // Orange
                    // Add more as needed...
                ],
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: { beginAtZero: true },
                y: { beginAtZero: true }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>