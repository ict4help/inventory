<style>
    .page {
        display: flex;
        flex-wrap: wrap;
        gap: 10px; /* Space between labels */
        justify-content: flex-start; /* Align labels to the start */
        align-items: flex-start;
        background: #f8f9fa; /* Light gray background for visibility */
        padding: 15px;
        /*border-radius: 8px;*/
    }

    .label {
        border: 1px solid black;
        padding: 10px;
/*        text-align: left;*/
        background: white;
        /*border-radius: 4px;*/
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        display: block; /* Ensures labels appear in a new row */
        width: 100%; /* Makes the label take full width of col-md-6 */
    }
</style>

	<!-- @php
        // Conversion Factors
        $inchToPixels = 96;
        $cmToPixels = 37.795;
        
        // Convert dimensions based on lmeasure
        $pwidthInPixels = ($labels->lmeasure == 'inch') ? $labels->pheight * $inchToPixels : $labels->pheight * $cmToPixels;
        $pheightInPixels = ($labels->lmeasure == 'inch') ? $labels->pwidth * $inchToPixels : $labels->pwidth * $cmToPixels;
    @endphp -->

<!-- <div class="page" style="height: {{ $pheightInPixels }}px; width: {{ $pwidthInPixels }}px;"> -->
<div class="page">
	<!-- @for ($i = $labels->lstart; $i < $labels->lend; $i++) -->
	    @php
	        // Conversion Factors
	        $inchToPixels = 96;
	        $cmToPixels = 37.795;
	        
	        // Convert dimensions based on lmeasure
	        $widthInPixels = ($labels->lmeasure === 'in') ? $labels->lwidth * $inchToPixels : $labels->lwidth * $cmToPixels;
	        $heightInPixels = ($labels->lmeasure === 'in') ? $labels->lheight * $inchToPixels : $labels->lheight * $cmToPixels;

	        $padTopInPixels = ($labels->lmeasure === 'in') ? $labels->padtop * $inchToPixels : $labels->padtop * $cmToPixels;
	        $padBottomInPixels = ($labels->lmeasure === 'in') ? $labels->padbottom * $inchToPixels : $labels->padbottom * $cmToPixels;
	        $padLeftInPixels = ($labels->lmeasure === 'in') ? $labels->padleft * $inchToPixels : $labels->padleft * $cmToPixels;
	        $padRightInPixels = ($labels->lmeasure === 'in') ? $labels->padright * $inchToPixels : $labels->padright * $cmToPixels;

	        //dd($widthInPixels);
	    @endphp

	    <div class="label" style="
	        width: {{ $widthInPixels }}px;
	        height: {{ $heightInPixels }}px;
	        margin-top: {{ $padTopInPixels }}px;
	        margin-bottom: {{ $padBottomInPixels }}px;
	        margin-left: {{ $padLeftInPixels }}px;
	        margin-right: {{ $padRightInPixels }}px;">
	        <!-- <p>labels Name: {{ $labels->lname }}</p>
	        <p>Start: {{ $labels->lstart }}</p>
	        <p>End: {{ $labels->lend }}</p>
	        <p>Measure: {{ $labels->lmeasure }}</p>
	        <p>Status: {{ $labels->status }}</p> -->
	    </div>
	<!-- @endfor -->
</div>