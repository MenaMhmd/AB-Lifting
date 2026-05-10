<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report of Thorough Examination</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 22px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .header p {
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }

        .top-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ddd;
        }

        .field-group {
            margin-bottom: 15px;
        }

        .field-group label {
            display: block;
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 5px;
            color: #000;
        }

        .field-group input[type="text"],
        .field-group input[type="date"],
        .field-group textarea {
            width: 100%;
            padding: 6px;
            border: 1px solid #333;
            font-size: 12px;
            font-family: Arial, sans-serif;
        }

        .field-group textarea {
            resize: vertical;
            min-height: 50px;
        }

        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }

        .equipment-section {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f9f9f9;
            border: 1px solid #ddd;
        }

        .questions-section {
            margin: 20px 0;
            padding: 15px;
            background: #fafafa;
            border: 1px solid #ddd;
        }

        .question-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding: 8px;
            background: white;
            border-left: 3px solid #666;
        }

        .question-text {
            font-size: 12px;
            font-weight: bold;
            flex: 1;
        }

        .radio-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .radio-group input[type="radio"] {
            width: 16px;
            height: 16px;
        }

        .sub-questions {
            margin-left: 20px;
            padding-left: 15px;
            border-left: 2px solid #ccc;
        }

        .defect-section {
            margin: 20px 0;
            padding: 15px;
            background: #fff9e6;
            border: 2px solid #ffc107;
        }

        .defect-section h3 {
            font-size: 13px;
            margin-bottom: 10px;
            color: #856404;
        }

        .defect-note {
            font-size: 10px;
            color: #666;
            font-style: italic;
            margin-top: 5px;
        }

        .danger-question {
            background: #fff3cd;
            padding: 10px;
            margin: 10px 0;
            border-left: 4px solid #ffc107;
        }

        .observation-section {
            margin: 20px 0;
        }

        .observation-section textarea {
            width: 100%;
            min-height: 80px;
            padding: 8px;
            border: 1px solid #333;
            font-size: 12px;
            font-family: Arial, sans-serif;
        }

        .safe-operate {
            margin: 25px 0;
            padding: 20px;
            background: #e8f5e9;
            border: 3px solid #4caf50;
            text-align: center;
        }

        .safe-operate .question-text {
            font-size: 16px;
            font-weight: bold;
            color: #2e7d32;
            margin-bottom: 15px;
        }

        .safe-operate .radio-group {
            justify-content: center;
            gap: 30px;
        }

        .signature-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #000;
        }

        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .signature-box {
            border: 1px solid #333;
            padding: 15px;
            min-height: 100px;
        }

        .signature-box label {
            font-weight: bold;
            font-size: 11px;
            display: block;
            margin-bottom: 10px;
        }

        .signature-line {
            border-bottom: 2px solid #000;
            height: 50px;
            margin-top: 15px;
        }

        .signature-label {
            font-size: 10px;
            margin-top: 5px;
            font-weight: bold;
        }

        .version-info {
            text-align: right;
            font-size: 9px;
            color: #666;
            margin-top: 20px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>REPORT OF THOROUGH EXAMINATION</h1>
            <p>This report complies with the requirements of the Lifting Operations and Lifting Equipment Regulations 1998</p>
        </div>

        <div class="top-info">
            <div class="field-group">
                <label>Date of Thorough Examination:</label>
                <input type="date">
            </div>
            <div class="field-group">
                <label>Date of Report:</label>
                <input type="date">
            </div>
            <div class="field-group">
                <label>Report number:</label>
                <input type="text">
            </div>
        </div>

        <div class="two-column">
            <div class="field-group">
                <label>Name and Address of employer for whom the thorough examination was made:</label>
                <textarea></textarea>
            </div>
            <div class="field-group">
                <label>Address of premises at which the examination was made:</label>
                <textarea></textarea>
            </div>
        </div>

        <div class="equipment-section">
            <div class="field-group">
                <label>Description and identification of the equipment:</label>
                <textarea style="min-height: 40px;"></textarea>
            </div>
            <div class="field-group">
                <label>Safe Working Load(s):</label>
                <input type="text">
            </div>
            <div class="field-group">
                <label>Date of manufacture if known:</label>
                <input type="date">
            </div>
            <div class="field-group">
                <label>Date of last thorough examination:</label>
                <input type="date">
            </div>
        </div>

        <div class="questions-section">
            <div class="question-row">
                <div class="question-text">Is this the first examination after installation or assembly at a new site or location?</div>
                <div class="radio-group">
                    <label><input type="radio" name="q1" value="yes"> YES</label>
                    <label><input type="radio" name="q1" value="no"> NO</label>
                </div>
            </div>

            <div style="margin-top: 15px;">
                <div class="question-row">
                    <div class="question-text">If the answer to the above question is YES has the equipment been installed correctly?</div>
                    <div class="radio-group">
                        <label><input type="radio" name="q2" value="yes"> YES</label>
                        <label><input type="radio" name="q2" value="no"> NO</label>
                    </div>
                </div>
            </div>

            <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd;">
                <div style="font-weight: bold; font-size: 12px; margin-bottom: 12px;">Was the examination carried out:</div>
                <div class="sub-questions">
                    <div class="question-row">
                        <div class="question-text">Within an interval of 6 months?</div>
                        <div class="radio-group">
                            <label><input type="radio" name="q3" value="yes"> YES</label>
                            <label><input type="radio" name="q3" value="no"> NO</label>
                        </div>
                    </div>
                    <div class="question-row">
                        <div class="question-text">Within an interval of 12 months?</div>
                        <div class="radio-group">
                            <label><input type="radio" name="q4" value="yes"> YES</label>
                            <label><input type="radio" name="q4" value="no"> NO</label>
                        </div>
                    </div>
                    <div class="question-row">
                        <div class="question-text">In accordance with an examination scheme?</div>
                        <div class="radio-group">
                            <label><input type="radio" name="q5" value="yes"> YES</label>
                            <label><input type="radio" name="q5" value="no"> NO</label>
                        </div>
                    </div>
                    <div class="question-row">
                        <div class="question-text">After the occurrence of exceptional circumstances?</div>
                        <div class="radio-group">
                            <label><input type="radio" name="q6" value="yes"> YES</label>
                            <label><input type="radio" name="q6" value="no"> NO</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="defect-section">
            <h3>Identification of any part found to have a defect which is or could become a danger to persons and a description of the defect:</h3>
            <textarea style="width: 100%; min-height: 80px; padding: 8px; border: 1px solid #ffc107; font-size: 12px;"></textarea>
            <div class="defect-note">(If none state NONE)</div>

            <div class="danger-question" style="margin-top: 15px;">
                <div class="question-row" style="background: transparent; border: none; padding: 0;">
                    <div class="question-text">Is the above an existing or imminent danger to persons *Note-This is a reportable defect</div>
                    <div class="radio-group">
                        <label><input type="radio" name="q7" value="yes"> YES</label>
                        <label><input type="radio" name="q7" value="no"> NO</label>
                    </div>
                </div>
            </div>

            <div class="danger-question">
                <div class="question-row" style="background: transparent; border: none; padding: 0;">
                    <div class="question-text">Is the above a defect which is not yet but could become a danger to persons:</div>
                    <div class="radio-group">
                        <label><input type="radio" name="q8" value="yes"> YES</label>
                        <label><input type="radio" name="q8" value="no"> NO</label>
                    </div>
                </div>
                <div style="margin-top: 10px;">
                    <label style="font-size: 11px; font-weight: bold;">(If YES state the date by when)</label>
                    <input type="date" style="width: 200px; padding: 5px; margin-top: 5px; border: 1px solid #ffc107;">
                </div>
            </div>

            <div class="field-group" style="margin-top: 15px;">
                <label>Particulars of any repair, renewal or alteration required to remedy the defect identified above:</label>
                <textarea style="min-height: 60px; border: 1px solid #ffc107;"></textarea>
            </div>
        </div>

        <div class="field-group">
            <label>Particulars of any tests carried out as part of the examination:</label>
            <textarea style="min-height: 60px;"></textarea>
            <div class="defect-note">(If none state NONE)</div>
        </div>

        <div class="observation-section">
            <label style="font-weight: bold; font-size: 12px; display: block; margin-bottom: 8px;">Observations / additional comments relative to this thorough examination:</label>
            <textarea></textarea>
        </div>

        <div class="safe-operate">
            <div class="question-text">IS THIS EQUIPMENT SAFE TO OPERATE?</div>
            <div class="radio-group">
                <label><input type="radio" name="safe" value="yes"> YES</label>
                <label><input type="radio" name="safe" value="no"> NO</label>
            </div>
        </div>

        <div class="signature-section">
            <div class="signature-grid">
                <div class="signature-box">
                    <label>Name & Qualifications of person making this report:</label>
                    <input type="text" style="width: 100%; padding: 6px; border: 1px solid #333; margin-bottom: 8px;" placeholder="Name">
                    <input type="text" style="width: 100%; padding: 6px; border: 1px solid #333;" placeholder="Qualifications">
                </div>
                <div class="signature-box">
                    <label>Name of person signing or authenticating this report on behalf of the author:</label>
                    <input type="text" style="width: 100%; padding: 6px; border: 1px solid #333;">
                    <div class="signature-line"></div>
                    <div class="signature-label">Signature:</div>
                </div>
            </div>

            <div class="two-column">
                <div class="field-group">
                    <label>Latest date by which next thorough examination must be carried out:</label>
                    <input type="date">
                </div>
                <div class="field-group">
                    <label>Name and address of employer of persons making and authenticating this report:</label>
                    <textarea style="min-height: 50px;"></textarea>
                </div>
            </div>
        </div>

        <div class="version-info">
            LEEA-030.1a3 Report of Thorough Examination (Full) Version 2 August 2019
        </div>
    </div>
</body>

</html>