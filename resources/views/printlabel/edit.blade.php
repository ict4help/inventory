@extends('layouts.app')

@section('content')

<?php use App\Models\PrintLabel;?>
@php
use Milon\Barcode\DNS1D;
use Milon\Barcode\DNS2D;
@endphp

@if(PrintLabel::isUser() OR PrintLabel::isAdmin())

<title>{{ __('Edit Label') }}</title>

<style>
    .section { flex: 1; margin-bottom: 20px; padding: 10px; border: 2px dashed green; }
    .itemlabel { flex: 1; margin-bottom: 20px; padding: 10px; border: 1px solid green; }
    .drop-zone { position: absolute; height: {{$labelHeight}}px; width: {{$labelWidth}}px; border: 2px dashed gray; }

    #labelPreview {
        position: relative;
        margin: 20px auto;
        border: 2px dashed #ccc;
        background-color: #f9f9f9;
        overflow: hidden;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        transition: width 0.3s ease, height 0.3s ease;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    }

    .field-preview {
        position: absolute;
        cursor: move;
        background: rgba(0, 0, 0, 0.1);
        padding: 10px;
        border: 1px dashed gray;
        height: {{$labelHeight}}px;
        width: {{$labelWidth}}px;
        resize: both;
        overflow: auto;
    }

    .selected-field {
        background: rgba(0, 0, 255, 0.2);
        border: 2px solid blue;
    }
</style>

<div class="container-fluid mt-2">
    <div class="text-left fs-4"><b>{{ __('PrintLabel') }} | {{ __('Edit') }}</b></div><hr>
    <div class="row justify-content-center">
        <div class="col-sm-12 col-md-6 border">
            <h3 class="text-center">{{ __('general.Item')}} | {{ __('general.Label')}}</h3>
            <div class="section shadow">
                <h3 class="itemlabel shadow">{{ __('Item') }}: {!! $printlabels->printLabelItemName['item_name'] ?? ''!!}</h3>
                <h3 class="itemlabel shadow">{{ __('Label') }}: {!! $printlabels->printLabelLabelName['lname'] ?? ''!!}</h3>
            </div>

            <button class="btn btn-sm btn-outline-success" onclick="saveLabelConfiguration()">{{ __('general.Save')}}</button>
            <button class="btn btn-sm btn-outline-warning"><a href="{{ route('printlabel.export', $printlabels->id) }}">{{ __('general.Print')}}</a></button>
            <button class="btn btn-sm btn-outline-info" onclick="window.location.href='{{ route('printlabel.index') }}'">Cancel</button>
        </div>

        <div class="col-sm-12 col-md-6 border">
            <h3 class="text-center">Label Preview</h3>
            <div id="labelPreview" class="drop-zone">
                <!-- <p>Drag fields here</p> -->

                <!-- Load existing fields -->
                @foreach($itemsdata as $field)
                    <div class="field-preview"
                        style="left: {{ $field['left'] }}px; top: {{ $field['top'] }}px; width: {{ $field['width'] }}px; height: {{ $field['height'] }}px;"
                        data-item-id="{{ $printlabels->item_id }}">
                        @if(Str::contains($field->field_name, 'barcode1d'))
                            {!! DNS1D::getBarcodeHTML($field->itemdata, 'C128') !!}
                        @elseif(Str::contains($field->field_name, 'barcode2d'))
                            {!! DNS2D::getBarcodeHTML($field->itemdata, 'QRCODE') !!}
                        @else
                        <!-- {{ $field['itemdata'] }} -->
                            {!! $field->itemdata !!}
                        @endif                        
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        setupDragAndDrop();
        makeFieldsDraggableResizable();
    });

    function setupDragAndDrop() {
        const labelPreview = document.getElementById("labelPreview");

        labelPreview.addEventListener("dragover", function (event) {
            event.preventDefault();
        });

        labelPreview.addEventListener("drop", function (event) {
            event.preventDefault();
            
            const fieldData = event.dataTransfer.getData("text/plain");
            if (!fieldData) return;

            try {
                const parsedData = JSON.parse(fieldData);

                const fieldElement = document.createElement("div");
                fieldElement.classList.add("field-preview");
                fieldElement.textContent = parsedData.value;
                fieldElement.dataset.itemId = parsedData.id;

                fieldElement.style.left = `${event.offsetX}px`;
                fieldElement.style.top = `${event.offsetY}px`;

                labelPreview.appendChild(fieldElement);

                makeFieldsDraggableResizable();
            } catch (error) {
                console.error("Error parsing dropped data:", error);
            }
        });
    }

    function makeFieldsDraggableResizable() {
        document.querySelectorAll(".field-preview").forEach(field => {
            let isResizing = false;

            const resizer = document.createElement("div");
            resizer.style.width = "10px";
            resizer.style.height = "10px";
            // resizer.style.background = "blue";
            resizer.style.background = "";
            resizer.style.position = "absolute";
            resizer.style.bottom = "0";
            resizer.style.right = "0";
            resizer.style.cursor = "nwse-resize";
            field.appendChild(resizer);

            resizer.addEventListener("mousedown", (event) => {
                event.stopPropagation();
                isResizing = true;

                let startX = event.clientX;
                let startY = event.clientY;
                let startWidth = field.offsetWidth;
                let startHeight = field.offsetHeight;

                function resizeMove(e) {
                    if (isResizing) {
                        field.style.width = `${startWidth + (e.clientX - startX)}px`;
                        field.style.height = `${startHeight + (e.clientY - startY)}px`;
                    }
                }

                function stopResize() {
                    isResizing = false;
                    document.removeEventListener("mousemove", resizeMove);
                    document.removeEventListener("mouseup", stopResize);
                }

                document.addEventListener("mousemove", resizeMove);
                document.addEventListener("mouseup", stopResize);
            });

            field.addEventListener("mousedown", function (e) {
                if (isResizing) return;

                let startX = e.clientX - field.offsetLeft;
                let startY = e.clientY - field.offsetTop;

                function moveField(e) {
                    field.style.left = `${e.clientX - startX}px`;
                    field.style.top = `${e.clientY - startY}px`;
                }

                function stopMove() {
                    document.removeEventListener("mousemove", moveField);
                    document.removeEventListener("mouseup", stopMove);
                }

                document.addEventListener("mousemove", moveField);
                document.addEventListener("mouseup", stopMove);
            });
        });
    }

    function saveLabelConfiguration() {
        let fieldsData = Array.from(document.querySelectorAll(".field-preview")).map(field => ({
            itemdata: field.textContent,
            left: field.style.left.replace("px", ""),
            top: field.style.top.replace("px", ""),
            width: field.offsetWidth,
            height: field.offsetHeight
        }));

        let itemId = document.querySelector(".field-preview")?.dataset.itemId;
        if (!itemId) return alert("No item associated with fields!");

        fetch("{{ route('printlabel.update', $printlabels->id) }}", {
            method: "POST",
            headers: { 
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content, 
                "Content-Type": "application/json" 
            },
            body: JSON.stringify({ 
                _method: "PUT",
                label_id: "{{ $printlabels->id }}", 
                item_id: itemId,
                fields: fieldsData 
            })
        }).then(res => res.json())
          .then(data => alert(data.message))
          .catch(error => console.error("Error saving label configuration:", error));
    }
</script>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop
