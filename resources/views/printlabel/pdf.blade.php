<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        /* Page container */
        .label-table {
            /*width: {{ $pageWidth }}px;
            width: {{ $pageHeight }}px;*/
            border-collapse: separate; /* Allow spacing between cells */
            border-spacing: {{ $labelSpaceBottom }}px {{ $labelSpaceLeft }}px; /* Adds space between labels */
            padding: {{ $paddingTop }}px {{ $paddingRight }}px {{ $paddingBottom }}px {{ $paddingLeft }}px; /* Padding around the page */
            margin: 0 auto; /* Center the table horizontally */
        }

        /* Label cell */
        .label {
            position: relative;
            width: {{ $labelWidth }}px;
            height: {{ $labelHeight }}px;
            border: 1px dashed #000;
            text-align: left;
            vertical-align: top;
            box-sizing: border-box;
            background-color: #fff; /* Prevent overlapping effects */
        }

        /* Position fields inside label */
        .itemdata {
            position: absolute;
            font-size: 12px;
            white-space: nowrap;
        }
    </style>

</head>
<body>

<table class="label-table">
    <tbody>
        @php 
            // Adjust the number of columns so labels fit better within the page width
            $availableWidth = $pageWidth - $paddingLeft - $paddingRight;  // Total available space
            $cols = floor($availableWidth / ($labelWidth + $paddingLeft + $paddingRight)); 
        @endphp

        @for ($i = $lstart; $i <= $lend; $i += $cols)
            <tr>
                @for ($j = 0; $j < $cols && ($i + $j) < $lend; $j++)
                    <td class="label">
                        @foreach ($fields as $field)
                            <div class="itemdata"
                                 style="left: {{ $field->left }}px;
                                        top: {{ $field->top }}px;
                                        width: {{ $field->width }}px;
                                        height: {{ $field->height }}px;">
                                <!-- {{ $field->itemdata }} -->
                                {!! $field->itemdata !!}
                            </div>

                            <!-- @php
                                $value = $field->itemdata ?? '';
                                $is1D = str_starts_with($value, 'BARCODE1D:');
                                $is2D = str_starts_with($value, 'BARCODE2D:');
                            @endphp

                            <div class="itemdata"
                                 style="left: {{ $field->left }}px;
                                        top: {{ $field->top }}px;
                                        width: {{ $field->width }}px;
                                        height: {{ $field->height }}px;">
                                        @php
                                            $barcodeText = '';

                                            if (!empty($field->itemdata) && is_string($field->itemdata)) {
                                                $cleanValue = trim(strip_tags($field->itemdata)); // remove any HTML tags and whitespace

                                                if (!empty($cleanValue)) {
                                                    $barcodeText = $cleanValue;
                                                }
                                            }
                                        @endphp
                                @if ($is1D)
                                    {!! DNS1D::getBarcodeHTML($barcodeText, 'C128') !!}
                                @elseif ($is2D)
                                    {!! DNS2D::getBarcodeHTML(substr($value, 10), 'QRCODE') !!}
                                @else
                                    {!! $value !!}
                                @endif
                            </div> -->
                        @endforeach
                    </td>
                @endfor
            </tr>
        @endfor
    </tbody>
</table>

</body>
</html>
