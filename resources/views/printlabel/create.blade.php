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
        .field-preview { 
            position: absolute; 
            cursor: move; 
            background: rgba(0, 0, 0, 0.1); 
            padding: 10px;  
            border: 1px dashed gray; 
            min-height: 40px; 
            line-height: 40px;
            transition: background 0.2s, border 0.2s;
            resize: both; /* Allow resizing */
            overflow: auto;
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
                <div class="section"><h3>{{ __('general.Items') }}</h3><ul id="items"></ul></div>
                <div class="section"><h3>{{ __('general.Details') }}</h3><ul id="itemDetails"></ul></div>
                <div class="section"><h3>{{ __('general.Label') }}</h3><div id="labelContainer"></div></div>
                <button onclick="saveLabelConfiguration()">{{ __('general.Save') }}</button>
                <button onclick="window.location.href='{{ route('printlabel.index') }}'">{{ __('general.Cancel') }}</button>
            </div>
            <div class="col"><h3>{{ __('general.Preview') }}</h3>
                <div id="labelPreview" class="drop-zone">
                    <p>{{ __('general.Drag_Fields_Here') }}</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () { 
            getItems(); 
            getLabels(); 
            setupDragAndDrop(); 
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

            // Make fields resizable & draggable
            function makeResizableDraggable(field) {
                let isResizing = false;

                // Create resize handle
                const resizer = document.createElement("div");
                resizer.style.width = "10px";
                resizer.style.height = "10px";
                resizer.style.background = "blue";
                resizer.style.position = "absolute";
                resizer.style.bottom = "0";
                resizer.style.right = "0";
                resizer.style.cursor = "nwse-resize";
                field.appendChild(resizer);

                // Resize logic
                resizer.addEventListener("mousedown", (event) => {
                    event.stopPropagation();
                    isResizing = true;

                    let startX = event.clientX;
                    let startY = event.clientY;
                    let startWidth = parseInt(document.defaultView.getComputedStyle(field).width, 10);
                    let startHeight = parseInt(document.defaultView.getComputedStyle(field).height, 10);

                    function resizeMove(e) {
                        if (isResizing) {
                            let newWidth = startWidth + (e.clientX - startX);
                            let newHeight = startHeight + (e.clientY - startY);
                            field.style.width = `${newWidth}px`;
                            field.style.height = `${newHeight}px`;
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

                // Dragging logic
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
            }

            // Apply to all existing fields
            document.querySelectorAll(".field-preview").forEach(makeResizableDraggable);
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
                defaultOption.textContent = "{{ __('general.Label_Designer') }}";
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

                    table.appendChild(tbody);
                    detailsContainer.appendChild(table);
                })
                .catch(error => console.error("{{ __('general.Error_Fetching_Item_Details') }}", error));
        }


        // this is used when labels are showed all in column
        // Fetch and display labels for selection
        /*function getLabels() {
            fetch("{{ url('/labels') }}").then(res => res.json()).then(labels => {
                const labelContainer = document.getElementById("labelContainer");
                labelContainer.innerHTML = "";
                labels.forEach(label => {
                    let el = document.createElement("div");
                    el.classList.add("label");
                    el.textContent = `Label: ${label.lname}`;
                    el.dataset.labelId = label.id;
                    el.addEventListener("click", function () {
                        document.querySelectorAll(".label").forEach(l => l.classList.remove("selected-label"));
                        el.classList.add("selected-label");
                    });
                    labelContainer.appendChild(el);
                });
            });
        }*/

        // this is used when labels are showed on dropdown
        function getLabels() {
            fetch("{{ url('/labels') }}")
                .then(res => res.json())
                .then(labels => {
                    const labelContainer = document.getElementById("labelContainer");
                    labelContainer.innerHTML = "";

                    // Create a dropdown
                    const select = document.createElement("select");
                    select.id = "labelDropdown";

                    // Add a default option
                    const defaultOption = document.createElement("option");
                    defaultOption.textContent = "{{ __('general.Select_A_Label') }}";
                    defaultOption.value = "";
                    select.appendChild(defaultOption);

                    // Populate dropdown with labels
                    labels.forEach(label => {
                        let option = document.createElement("option");
                        option.value = label.id;
                        option.textContent = label.lname; // Assuming lname is the label name
                        select.appendChild(option);
                    });

                    // Listen for changes
                    select.addEventListener("change", function () {
                        if (this.value) {
                            console.log("{{ __('general.Selected_Label_ID') }}", this.value);
                        } else {
                            console.log("{{ __('general.Select_A_Label') }}");
                        }
                    });

                    labelContainer.appendChild(select);
                })
                .catch(error => console.error("{{ __('general.Select_A_Label') }}", error));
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

                    fieldElement.style.left = `${event.offsetX}px`;
                    fieldElement.style.top = `${event.offsetY}px`;

                    labelPreview.appendChild(fieldElement);

                } catch (error) {
                    console.error("{{ __('general.Error_Parsing_Dropped_Data') }}", error);
                }
            });
        }

        // Save label configuration
        function saveLabelConfiguration() {
            // this is used when labels are showed all in column
            /*let selectedLabel = document.querySelector(".selected-label");
            if (!selectedLabel) return alert("{{ __('general.Select_A_Label_First') }}");*/

            // this is used when labels are showed on dropdown
            let selectedLabel = document.getElementById("labelDropdown").value;
            if (!selectedLabel) return alert("{{ __('general.Select_A_Label_First') }}");

            let fieldsData = Array.from(document.querySelectorAll(".field-preview")).map(field => ({
                //field_name: field.dataset.fieldType,  // Store the specific field type
                itemdata: field.textContent,  // Store the field value
                left: field.style.left.replace("px", ""),
                top: field.style.top.replace("px", ""),
                width: field.offsetWidth,
                height: field.offsetHeight
            }));

            // Ensure we get item_id from the first field or another reliable source
            let itemId = document.querySelector(".field-preview")?.dataset.itemId; 

            if (!itemId) {
                return alert("{{ __('general.No_Item_Associated_With_Fields') }}"); 
            }

            fetch("{{ url('/saveLabelConfig') }}", {
                method: "POST",
                headers: { 
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content, 
                    "Content-Type": "application/json" 
                },
                body: JSON.stringify({ 
                    //label_id: selectedLabel.dataset.labelId, // this is used when labels are showed all in column
                    label_id: selectedLabel, // this is used when labels are showed on dropdown
                    item_id: itemId, // Store item_id separately
                    fields: fieldsData 
                })
            }).then(res => res.json())
              .then(data => alert(data.message))
              .catch(error => console.error("{{ __('general.Error_Saving_Label_Sonfiguration') }}", error));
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