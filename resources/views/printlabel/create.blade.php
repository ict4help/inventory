@extends('layouts.app')

@section('content')

<?php use App\Models\PrintLabel;?>

@if(PrintLabel::isUser() OR PrintLabel::isAdmin())

<title>{{ __('general.Label_Designer') }}</title>
    <style>
        body /*{ display: flex; gap: 20px; padding: 20px; }*/
        .column { flex: 1; border: 1px solid black; padding: 10px; height: 500px; overflow-y: auto; display: flex; flex-direction: column; }
        .section { flex: 1; margin-bottom: 20px; padding: 10px; border: 1px solid gray; }
        .item, .label, .field { padding: 5px; margin: 5px 0; background: #f1f1f1; border: 1px solid #ccc; cursor: grab; }
        .label { text-align: center; cursor: pointer; }
        .selected-label { border: 3px solid blue; }
        .drop-zone { min-height: 60px; padding: 10px; border: 2px dashed gray; margin-top: 10px; text-align: center; position: relative; height:250px }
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

            background-image:
                linear-gradient(to right, #ddd 1px, transparent 1px),
                linear-gradient(to bottom, #ddd 1px, transparent 1px);
            background-size: 10px 10px; /* This matches your snap-to-grid size */
            /*border: 1px solid #ccc;*/
            box-sizing: border-box;
        }

        #labelPreview::before {
            content: "{{ __('general.Drag_Fields_Here') }}";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #aaa;
            font-size: 14px;
            pointer-events: none;
        }

        .field-preview {
            position: absolute;
            cursor: move;
            background: rgba(0, 0, 0, 0.1);
            padding: 5px;
            border: 1px dashed gray;
            /*min-height: 40px;*/
            transition: background 0.2s, border 0.2s;
            /*resize: both;*/ /* Allow resizing */
            resize: none; /* Keep the resize container left corner still */
            overflow: auto;

            /* Add these to align text */
            display: flex;
            align-items: flex-start; /* Vertical: top */
            justify-content: flex-start; /* Horizontal: left */
            line-height: normal; /* reset line height */
        }

        /* Highlighted state */
        .field-preview.selected-field {
            background: rgba(0, 0, 255, 0.2);
            border: 2px solid blue;
        }

        table {
            border-collapse: collapse;
        }

        td {
            padding: 10px;
        }

    </style>
    <div class="container-fluid mt-2">
        <div class="row">
            <div class="col">
                <div class="section"><h3>{{ __('general.Label') }}</h3><div id="labelContainer"></div></div>
                <div class="section"><h3>{{ __('general.Items') }}</h3><ul id="items"></ul></div>
                <div class="section"><h3>{{ __('general.Details') }}</h3><ul id="itemDetails"></ul></div>                
                <button onclick="saveLabelConfiguration()">{{ __('general.Save') }}</button>
                <button onclick="window.location.href='{{ route('printlabel.index') }}'">{{ __('general.Cancel') }}</button>
            </div>
            <div class="col"><h3>{{ __('general.Preview') }}</h3>
                <i class="bi bi-arrow-right"></i> {{ __('general.First_Select_The_Label') }}<br>
                <i class="bi bi-arrow-right"></i> {{ __('general.Container_Above_Other') }}<hr>
                </ul>
                <label><input type="checkbox" id="toggleGrid" checked> {{ __('general.Show_Grid') }}</label>
                <div id="labelPreview" class="drop-zone">
                    <!-- <p>{{ __('general.Drag_Fields_Here') }}</p> --> <!-- // Is comment because we use it in labelPreview class css -->
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("toggleGrid").addEventListener("change", function () {
            const labelPreview = document.getElementById("labelPreview");
            labelPreview.style.backgroundImage = this.checked
                ? 'linear-gradient(to right, #ddd 1px, transparent 1px), linear-gradient(to bottom, #ddd 1px, transparent 1px)'
                : 'none';
        });

        document.addEventListener("DOMContentLoaded", function () { 
            getItems(); 
            getLabels(); 
            setupDragAndDrop();
            makeFieldsDraggableResizable() 
            setupKeyboardNavigation();
        });

        // Resize the .field-preview elements with the mouse
        document.addEventListener("DOMContentLoaded", function () {
            let activeField = null;

            document.body.addEventListener("click", function (event) {
                if (event.target.classList.contains("field-preview")) {
                    document.querySelectorAll(".field-preview").forEach(field => 
                        field.classList.remove("selected-field")
                    );
                    event.target.classList.add("selected-field");
                    activeField = event.target;
                }
            });
        });

        function getItems() {
            fetch("{{ url('/items') }}").then(res => res.json()).then(items => {
                const itemList = document.getElementById("items");
                itemList.innerHTML = "";

                // Create a dropdown
                const select = document.createElement("select");
                select.id = "itemDropdown";

                // Add a default option
                const defaultOption = document.createElement("option");
                defaultOption.textContent = "{{ __('general.Select_An_Item') }}";
                defaultOption.value = "";
                select.appendChild(defaultOption);

                // Populate dropdown with items
                items.forEach(item => {
                    let option = document.createElement("option");
                    option.value = item.id;
                    option.textContent = `${item.item_name} - ${item.item_code}`;
                    select.appendChild(option);
                });

                // Listen for changes and fetch item details
                select.addEventListener("change", function () {
                    if (this.value) {
                        getItemDetails(this.value);
                    }
                });

                itemList.appendChild(select);
            });
        }

        function getItemDetails(itemId) {
            fetch(`{{ url('/getitemdetails') }}/${itemId}`)
                .then(response => response.json())
                .then(data => {
                    const detailsContainer = document.getElementById("itemDetails");
                    detailsContainer.innerHTML = ""; // Clear previous content

                    let table = document.createElement("table");
                    table.border = "1";
                    let tbody = document.createElement("tbody");

                    // Fields to display
                    const fields = {
                        {{ __('general.Name') }}: data.name,
                        {{ __('general.Code') }}: data.itemcode,
                        {{ __('general.Serial') }}: data.itemserial,
                        {{ __('general.Location') }}: data.itemlocation
                    };

                    for (const [key, value] of Object.entries(fields)) {
                        let row = document.createElement("tr");

                        let labelCell = document.createElement("td");
                        labelCell.textContent = key.replace(/_/g, " ").toUpperCase() + ":";
                        row.appendChild(labelCell);

                        let valueCell = document.createElement("td");
                        valueCell.textContent = value;
                        valueCell.classList.add("field"); 
                        valueCell.draggable = true;
                        
                        // Drag start event for each field
                        valueCell.addEventListener("dragstart", (event) => {
                            event.stopPropagation(); // Prevent event from affecting other elements
                            event.dataTransfer.setData("text/plain", JSON.stringify({
                                id: data.id,
                                field: key,   // Store the field type
                                value: value  // Store the dragged value
                            }));
                        });

                        row.appendChild(valueCell);
                        tbody.appendChild(row);
                    }

                    // Drag start event for each barcode ield
                    // 1D Barcode row
                    const barcode1dRow = document.createElement("tr");
                    const barcode1dLabel = document.createElement("td");
                    barcode1dLabel.textContent = "1D Barcode:";
                    const barcode1dValue = document.createElement("td");
                    barcode1dValue.innerHTML = data.barcode1d;
                    barcode1dValue.classList.add("field");
                    barcode1dValue.draggable = true;

                    barcode1dValue.addEventListener("dragstart", (event) => {
                        event.stopPropagation();
                        event.dataTransfer.setData("text/plain", JSON.stringify({
                            id: data.id,
                            field: "barcode1d",
                            value: data.barcode1d
                        }));
                    });

                    barcode1dRow.appendChild(barcode1dLabel);
                    barcode1dRow.appendChild(barcode1dValue);
                    tbody.appendChild(barcode1dRow);

                    // 2D Barcode row
                    const barcode2dRow = document.createElement("tr");
                    const barcode2dLabel = document.createElement("td");
                    barcode2dLabel.textContent = "2D Barcode:";
                    const barcode2dValue = document.createElement("td");
                    barcode2dValue.innerHTML = data.barcode2d;
                    barcode2dValue.classList.add("field");
                    barcode2dValue.draggable = true;

                    barcode2dValue.addEventListener("dragstart", (event) => {
                        event.stopPropagation();
                        event.dataTransfer.setData("text/plain", JSON.stringify({
                            id: data.id,
                            field: "barcode2d",
                            value: data.barcode2d
                        }));
                    });

                    barcode2dRow.appendChild(barcode2dLabel);
                    barcode2dRow.appendChild(barcode2dValue);
                    tbody.appendChild(barcode2dRow);

                    table.appendChild(tbody);
                    detailsContainer.appendChild(table);
                })
                .catch(error => console.error("{{ __('general.Error_Fetching_Item_Details') }}", error));
        }

        // This is used when labels are showed on dropdown
        function getLabels() {
            fetch("{{ url('/labels') }}")
                .then(res => res.json())
                .then(labels => {
                    const labelContainer = document.getElementById("labelContainer");
                    labelContainer.innerHTML = "";

                    const select = document.createElement("select");
                    select.id = "labelDropdown";

                    const defaultOption = document.createElement("option");
                    defaultOption.textContent = "{{ __('general.Select_A_Label') }}";
                    defaultOption.value = "";
                    select.appendChild(defaultOption);

                    labels.forEach(label => {
                        const option = document.createElement("option");
                        option.value = label.id;
                        option.textContent = label.lname;
                        option.dataset.width = label.lwidth;
                        option.dataset.height = label.lheight;
                        option.dataset.measure = label.lmeasure; // "in" or "cm"
                        select.appendChild(option);
                    });

                    select.addEventListener("change", function () {
                        const selectedOption = this.options[this.selectedIndex];
                        if (this.value) {
                            const width = parseFloat(selectedOption.dataset.width);
                            const height = parseFloat(selectedOption.dataset.height);
                            const measure = selectedOption.dataset.measure;

                            // Convert to px
                            const factor = measure === "in" ? 96 : 37.8;
                            const pxWidth = width * factor;
                            const pxHeight = height * factor;

                            const dropZone = document.getElementById("labelPreview");
                            dropZone.style.width = pxWidth + "px";
                            dropZone.style.height = pxHeight + "px";

                            console.log(`Label ID: ${this.value}, Size: ${width}${measure} x ${height}${measure} -> ${pxWidth}px x ${pxHeight}px`);
                        }
                    });

                    labelContainer.appendChild(select);
                })
                .catch(error => console.error("Failed to load labels", error));
        }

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
                    const parsedData = JSON.parse(fieldData); // Extract dragged field data

                    // Create a field element for the dropped field
                    const fieldElement = document.createElement("div");
                    fieldElement.classList.add("field-preview");
                    fieldElement.textContent = parsedData.value; // Show only the dragged field's value
                    fieldElement.dataset.itemId = parsedData.id; // Store item ID
                    fieldElement.dataset.fieldType = parsedData.field; // Store field type

                    // Set content based on field type
                    if (parsedData.field === "barcode1d" || parsedData.field === "barcode2d") {
                        fieldElement.innerHTML = parsedData.value;

                        // Force inner <img> to scale with the container
                        const img = fieldElement.querySelector("img");
                        if (img) {
                            img.style.width = "100%";
                            img.style.height = "100%";
                            img.style.objectFit = "fill";  // Force it to stretch exactly with container
                            img.style.display = "block";   // Avoid spacing issues
                            img.style.pointerEvents = "none"; // Prevent accidental dragging of the image itself
                        }
                    } else {
                        fieldElement.textContent = parsedData.value;
                    }

                    // fieldElement.style.position = "absolute";
                    fieldElement.style.left = `${event.offsetX}px`;
                    fieldElement.style.top = `${event.offsetY}px`;

                    labelPreview.appendChild(fieldElement);

                    makeFieldsDraggableResizable();

                } catch (error) {
                    console.error("{{ __('general.Error_Parsing_Dropped_Data') }}", error);
                }
            });

            let selectedItem = null;

            // When you click an item inside the drop-zone
            document.getElementById('labelPreview').addEventListener('click', function (e) {
                if (e.target.classList.contains('field-preview')) {
                    // Deselect previous item
                    if (selectedItem) {
                        selectedItem.style.outline = 'none';
                    }
                    // Select new item
                    selectedItem = e.target;
                    selectedItem.style.outline = '2px dashed red'; // highlight it
                }
            });

            // Listen for Delete key press
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Delete' && selectedItem) {
                    // Show confirmation
                    if (confirm("{{ __('general.Delete_Confirm') }}")) {
                        selectedItem.remove();
                        selectedItem = null;
                    } else {
                        // If canceled, just keep it selected
                        selectedItem.style.outline = '2px dashed red';
                    }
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
                        /*if (isResizing) {
                            const newWidth = startWidth + (e.clientX - startX);
                            const newHeight = startHeight + (e.clientY - startY);
                            field.style.width = `${newWidth}px`;
                            field.style.height = `${newHeight}px`;
                            // Do NOT touch .style.left or .style.top here
                        }*/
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

                    /*function moveField(e) {
                        field.style.left = `${e.clientX - startX}px`;
                        field.style.top = `${e.clientY - startY}px`;
                    }*/

                    function moveField(e) {
                        const gridSize = 10;
                        const labelPreview = document.getElementById("labelPreview");

                        let proposedLeft = e.clientX - startX;
                        let proposedTop = e.clientY - startY;

                        // Snap to grid
                        proposedLeft = Math.round(proposedLeft / gridSize) * gridSize;
                        proposedTop = Math.round(proposedTop / gridSize) * gridSize;

                        // Snap to nearby elements
                        const SNAP_DISTANCE = 10; // px
                        const currentRect = field.getBoundingClientRect();
                        const labelRect = labelPreview.getBoundingClientRect();

                        document.querySelectorAll(".field-preview").forEach(other => {
                            if (other === field) return;
                            const otherRect = other.getBoundingClientRect();

                            const offsetLeft = proposedLeft + labelRect.left;
                            const offsetTop = proposedTop + labelRect.top;

                            // Snap to left/right edges
                            if (Math.abs(offsetLeft - otherRect.left) < SNAP_DISTANCE) {
                                proposedLeft = otherRect.left - labelRect.left;
                            } else if (Math.abs(offsetLeft + currentRect.width - otherRect.right) < SNAP_DISTANCE) {
                                proposedLeft = otherRect.right - currentRect.width - labelRect.left;
                            }

                            // Snap to top/bottom edges
                            if (Math.abs(offsetTop - otherRect.top) < SNAP_DISTANCE) {
                                proposedTop = otherRect.top - labelRect.top;
                            } else if (Math.abs(offsetTop + currentRect.height - otherRect.bottom) < SNAP_DISTANCE) {
                                proposedTop = otherRect.bottom - currentRect.height - labelRect.top;
                            }

                            // Center align (horizontal)
                            const otherCenterX = otherRect.left + otherRect.width / 2;
                            const fieldCenterX = offsetLeft + currentRect.width / 2;
                            if (Math.abs(fieldCenterX - otherCenterX) < SNAP_DISTANCE) {
                                proposedLeft = otherCenterX - currentRect.width / 2 - labelRect.left;
                            }

                            // Center align (vertical)
                            const otherCenterY = otherRect.top + otherRect.height / 2;
                            const fieldCenterY = offsetTop + currentRect.height / 2;
                            if (Math.abs(fieldCenterY - otherCenterY) < SNAP_DISTANCE) {
                                proposedTop = otherCenterY - currentRect.height / 2 - labelRect.top;
                            }
                        });

                        field.style.left = `${proposedLeft}px`;
                        field.style.top = `${proposedTop}px`;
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

        function setupKeyboardNavigation() {
            const templateArea = document.getElementById("labelPreview");
            let fields = templateArea.getElementsByClassName("field-preview");
            let selectedIndex = -1;

            document.addEventListener("keydown", (event) => {
                if (fields.length === 0 || selectedIndex === -1) return;

                let selectedField = fields[selectedIndex];
                let step = 5; // Move by 5 pixels

                switch (event.key) {
                    case "ArrowRight":
                        event.preventDefault();
                        selectedField.style.left = `${parseInt(selectedField.style.left || 0) + step}px`;
                        break;
                    case "ArrowLeft":
                        event.preventDefault();
                        selectedField.style.left = `${parseInt(selectedField.style.left || 0) - step}px`;
                        break;
                    case "ArrowDown":
                        event.preventDefault();
                        selectedField.style.top = `${parseInt(selectedField.style.top || 0) + step}px`;
                        break;
                    case "ArrowUp":
                        event.preventDefault();
                        selectedField.style.top = `${parseInt(selectedField.style.top || 0) - step}px`;
                        break;
                    case "Tab":
                        event.preventDefault();
                        selectedIndex = (selectedIndex + 1) % fields.length; // Move to the next field
                        highlightSelectedField();
                        break;
                    case "Enter":
                        event.preventDefault();
                        selectedField.classList.toggle("selected-field"); // Toggle selection
                        break;
                }
            });

            function highlightSelectedField() {
                Array.from(fields).forEach((field, index) => {
                    if (index === selectedIndex) {
                        field.classList.add("highlighted-field");
                    } else {
                        field.classList.remove("highlighted-field");
                    }
                });
            }

            // Click to select a field
            templateArea.addEventListener("click", (event) => {
                if (!event.target.classList.contains("field-preview")) return;
                selectedIndex = Array.from(fields).indexOf(event.target);
                highlightSelectedField();
            });
        }

        // Save label configuration
        function saveLabelConfiguration() {
            let selectedLabel = document.getElementById("labelDropdown").value;
            if (!selectedLabel) return alert("Select a label first");

            // This will generate the barcode as raw HTML <div>
            let fieldsData = Array.from(document.querySelectorAll(".field-preview")).map(field => ({
                field_name: field.dataset.fieldType, // save field type
                itemdata: field.dataset.fieldType.startsWith("barcode") ? field.innerHTML : field.textContent, // save HTML for barcodes
                left: field.style.left.replace("px", ""),
                top: field.style.top.replace("px", ""),
                width: field.offsetWidth,
                height: field.offsetHeight
            }));

            // This will generate real barcode (as image)
            /*let fieldsData = Array.from(document.querySelectorAll(".field-preview")).map(field => {
                let fieldType = field.dataset.fieldType;
                let rawValue = field.dataset.value || field.textContent.trim();  // fallback if data-value is missing
                let content;

                if (fieldType.startsWith("barcode1d")) {
                    content = "BARCODE1D:" + rawValue;
                } else if (fieldType.startsWith("barcode2d")) {
                    content = "BARCODE2D:" + rawValue;
                } else {
                    content = rawValue;
                }

                return {
                    itemdata: content,
                    left: field.style.left.replace("px", ""),
                    top: field.style.top.replace("px", ""),
                    width: field.offsetWidth,
                    height: field.offsetHeight
                };
            });*/

            let itemId = document.querySelector(".field-preview")?.dataset.itemId;
            if (!itemId) return alert("No item associated!");

            fetch("{{ url('/saveLabelConfig') }}", {
                method: "POST",
                headers: { 
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content, 
                    "Content-Type": "application/json" 
                },
                body: JSON.stringify({ 
                    label_id: selectedLabel,
                    item_id: itemId,
                    fields: fieldsData
                })
            })
            .then(res => res.json())
            .then(data => alert(data.message))
            .catch(error => console.error("Error saving configuration", error));
        }

        // Add CSS for highlighting
        const style = document.createElement("style");
        style.textContent = `
            .highlighted-field {
                border: 2px dashed red;
            }
            .selected-field {
                background-color: rgba(255, 0, 0, 0.2);
            }
        `;
        document.head.appendChild(style);

        // Ensure function runs after DOM loads
        document.addEventListener("DOMContentLoaded", setupKeyboardNavigation);

    </script>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop