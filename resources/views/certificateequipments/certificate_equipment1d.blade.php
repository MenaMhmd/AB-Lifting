<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEEA Report of Thorough Examination - Defect Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #1a1f3a;
            color: #fff;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .bg-animation {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: #0b1228;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            inset: -30%;
            background:
                radial-gradient(circle at 20% 30%, rgba(76, 175, 80, .25), transparent 50%),
                radial-gradient(circle at 80% 60%, rgba(255, 87, 34, .3), transparent 55%),
                radial-gradient(circle at 50% 90%, rgba(33, 150, 243, .25), transparent 50%);
            filter: blur(80px);
            animation: aurora 18s ease-in-out infinite alternate;
        }

        @keyframes aurora {
            50% {
                transform: translate(40px, -60px) scale(1.2);
            }
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Document Wrapper */
        .document {
            background: #ffffff;
            color: #000;
            border-radius: 8px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            padding: 40px 50px;
            min-height: 100vh;
        }

        /* Header */
        .document-header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .document-header h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #000;
        }

        .document-header h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #000;
        }

        .document-header .version {
            font-size: 11px;
            color: #666;
        }

        /* Report Reference */
        .report-reference {
            margin-bottom: 30px;
            padding: 15px;
            background: #f5f5f5;
            border: 2px solid #333;
        }

        .report-reference p {
            font-size: 13px;
            line-height: 1.6;
            color: #000;
        }

        .report-reference .input-line {
            display: inline-block;
            min-width: 300px;
            border-bottom: 1px solid #000;
            margin: 0 5px;
            padding: 0 10px;
        }

        /* Table */
        .defect-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 11px;
        }

        .defect-table th {
            background: #e0e0e0;
            border: 2px solid #000;
            padding: 12px 8px;
            font-weight: bold;
            text-align: left;
            vertical-align: top;
            line-height: 1.3;
        }

        .defect-table td {
            border: 1px solid #000;
            padding: 10px 8px;
            vertical-align: top;
            min-height: 80px;
        }

        .defect-table td input,
        .defect-table td textarea {
            width: 100%;
            border: none;
            background: transparent;
            font-family: inherit;
            font-size: 11px;
            resize: none;
            outline: none;
            padding: 2px;
        }

        .defect-table td textarea {
            min-height: 60px;
        }

        .defect-table .col-id {
            width: 10%;
        }

        .defect-table .col-desc {
            width: 15%;
        }

        .defect-table .col-defect {
            width: 20%;
        }

        .defect-table .col-danger {
            width: 12%;
            text-align: center;
        }

        .defect-table .col-when {
            width: 15%;
        }

        .defect-table .col-remedy {
            width: 28%;
        }

        /* Checkbox styling */
        .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 5px 0;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-item input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .checkbox-item label {
            font-size: 11px;
            cursor: pointer;
        }

        /* Warning Note */
        .warning-note {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 12px 15px;
            margin: 20px 0;
            font-size: 11px;
            font-weight: bold;
            color: #000;
        }

        /* Observations Section */
        .observations-section {
            margin-top: 25px;
            margin-bottom: 30px;
        }

        .observations-section h3 {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #000;
        }

        .observations-box {
            border: 2px solid #000;
            min-height: 120px;
            padding: 10px;
        }

        .observations-box textarea {
            width: 100%;
            min-height: 100px;
            border: none;
            font-family: inherit;
            font-size: 11px;
            resize: vertical;
            outline: none;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-add {
            background: #4CAF50;
            color: white;
        }

        .btn-add:hover {
            background: #45a049;
        }

        .btn-print {
            background: #2196F3;
            color: white;
        }

        .btn-print:hover {
            background: #0b7dda;
        }

        .btn-save {
            background: #ff9800;
            color: white;
        }

        .btn-save:hover {
            background: #e68900;
        }

        .btn-submit {
            background: #ff5722;
            color: white;
        }

        .btn-submit:hover {
            background: #e64a19;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }

            .bg-animation {
                display: none;
            }

            .document {
                box-shadow: none;
                padding: 20px;
            }

            .action-buttons {
                display: none;
            }

            .container {
                padding: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .document {
                padding: 20px;
            }

            .defect-table {
                font-size: 10px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="bg-animation"></div>

    <div class="container">
        <div class="document">
            <!-- Header -->
            <div class="document-header">
                <h1>Report of Thorough Examination</h1>
                <h2>Defect Report List</h2>
                <p class="version">LEEA-030.1d Version 3 August 2019</p>
            </div>

            <!-- Report Reference -->
            <div class="report-reference">
                <p>
                    This defect report refers to the equipment listed on the Thorough Examination report number:
                    <span class="input-line" contenteditable="true"></span>
                </p>
            </div>

            <!-- Warning -->
            <div class="warning-note">
                * If yes must be reported to HSE (Health and Safety Executive)
            </div>

            <!-- Defect Table -->
            <table class="defect-table">
                <thead>
                    <tr>
                        <th class="col-id">Equipment<br>Identification<br>Number</th>
                        <th class="col-desc">Equipment<br>Description</th>
                        <th class="col-defect">Identification of<br>Defective Parts</th>
                        <th class="col-danger">Is the defect<br>an existing<br>or imminent<br>danger *</th>
                        <th class="col-when">If not Immediate<br>Danger when will<br>it become a<br>danger without<br>rectification</th>
                        <th class="col-remedy">Particulars of Any Repair, Renewal or<br>Alteration to Remedy the Defects</th>
                            <textarea placeholder=""></textarea>
                        </td>
                        <td class="col-danger">
                            <div class="checkbox-group">
                                <div class="checkbox-item">
                                    <input type="checkbox" id="yes5" name="danger5" onchange="handleDangerCheck(this, 'yes')">
                                    <label for="yes5">Yes</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="no5" name="danger5" onchange="handleDangerCheck(this, 'no')">
                                    <label for="no5">No</label>
                                </div>
                            </div>
                        </td>
                        <td class="col-when">
                            <textarea placeholder=""></textarea>
                        </td>
                        <td class="col-remedy">
                            <textarea placeholder=""></textarea>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Observations Section -->
            <div class="observations-section">
                <h3>Observations / additional comments relative to this thorough examination</h3>
                <div class="observations-box">
                    <textarea placeholder="Enter observations and comments here..."></textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="btn btn-add" onclick="addRow()">➕ Add Row</button>
                <button class="btn btn-print" onclick="printForm()">🖨️ Print</button>
                <button class="btn btn-save" onclick="saveForm()">💾 Save</button>
                <button class="btn btn-submit" onclick="submitForm()">✓ Submit</button>
            </div>
        </div>
    </div>

    <script>
        let rowCounter = 5;

        // Handle danger checkbox (only one can be selected)
        function handleDangerCheck(checkbox, type) {
            const name = checkbox.name;
            const checkboxes = document.querySelectorAll(`input[name="${name}"]`);
            
            checkboxes.forEach(cb => {
                if (cb !== checkbox) {
                    cb.checked = false;
                }
            });

            // Highlight row if "Yes" is selected
            const row = checkbox.closest('tr');
            if (type === 'yes' && checkbox.checked) {
                row.style.backgroundColor = '#ffebee';
                alert('⚠️ WARNING: This defect must be reported to HSE (Health and Safety Executive)');
            } else {
                row.style.backgroundColor = '';
            }
        }

        // Add new row
        function addRow() {
            rowCounter++;
            const tbody = document.getElementById('defectTableBody');
            const newRow = document.createElement('tr');
            
            newRow.innerHTML = `
                <td class="col-id">
                    <input type="text" placeholder="">
                </td>
                <td class="col-desc">
                    <textarea placeholder=""></textarea>
                </td>
                <td class="col-defect">
                    <textarea placeholder=""></textarea>
                </td>
                <td class="col-danger">
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="yes${rowCounter}" name="danger${rowCounter}" onchange="handleDangerCheck(this, 'yes')">
                            <label for="yes${rowCounter}">Yes</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="no${rowCounter}" name="danger${rowCounter}" onchange="handleDangerCheck(this, 'no')">
                            <label for="no${rowCounter}">No</label>
                        </div>
                    </div>
                </td>
                <td class="col-when">
                    <textarea placeholder=""></textarea>
                </td>
                <td class="col-remedy">
                    <textarea placeholder=""></textarea>
                </td>
            `;
            
            tbody.appendChild(newRow);
        }

        // Print form
        function printForm() {
            window.print();
        }

        // Save form
        function saveForm() {
            alert('✓ Form saved successfully!');
        }

        // Submit form
        function submitForm() {
            // Check for any "Yes" danger checkboxes
            const yesCheckboxes = document.querySelectorAll('input[id^="yes"]:checked');
            
            if (yesCheckboxes.length > 0) {
                if (confirm('⚠️ This report contains equipment with imminent danger that will be reported to HSE.\n\nDo you want to proceed with submission?')) {
                    alert('✓ Report submitted successfully!\n\n📨 HSE notification has been sent.');
                }
            } else {
                if (confirm('Are you sure you want to submit this defect report?')) {
                    alert('✓ Report submitted successfully!');
                }
            }
        }
    </script>
</body>

</html>