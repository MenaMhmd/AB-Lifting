<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report of Thorough Examination - LOLER 1998</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-group {
            display: flex;
            flex-direction: column;
        }

        .info-group.full {
            grid-column: 1 / -1;
        }

        .info-group label {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 5px;
            color: #333;
        }

        .info-group input,
        .info-group textarea {
            padding: 8px;
            border: 1px solid #999;
            font-size: 13px;
            font-family: Arial, sans-serif;
        }

        .info-group textarea {
            resize: vertical;
            min-height: 60px;
        }

        .status-legend {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            margin: 20px 0;
        }

        .status-legend h3 {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .status-legend ul {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .status-legend li {
            font-size: 12px;
        }

        .status-legend strong {
            display: inline-block;
            min-width: 60px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 11px;
        }

        table th {
            background: #333;
            color: white;
            padding: 10px 5px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #333;
        }
                            <option value="OBS">OBS</option>
                        </select>
                    </td>
                    <td>
                        <select>
                            <option value="">Select</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="reason-note">
            <strong>Reason for Examination:</strong>
            <span>Installation: A | 6 Monthly: B | 12 Monthly: C | Written Scheme: D | Exceptional Circumstance: E</span>
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <label>Name & qualifications of the person making this report:</label>
                <input type="text" placeholder="Name">
                <input type="text" placeholder="Qualifications">
            </div>
            <div class="signature-box">
                <label>Name of the person signing or authenticating this report on behalf of the author:</label>
                <input type="text" placeholder="Name">
                <div class="signature-line"></div>
                <div class="signature-label">Signature:</div>
            </div>
        </div>

        <div class="checkbox-group">
            <label>Defect / Observation sheet attached?</label>
            <input type="checkbox" id="defectYes">
            <label for="defectYes">Yes</label>
            <input type="checkbox" id="defectNo">
            <label for="defectNo">No</label>
        </div>
    </div>

    <script>
        function addRow() {
            const table = document.getElementById('equipmentTable').getElementsByTagName('tbody')[0];
            const newRow = table.insertRow();

            newRow.innerHTML = `
                <td><input type="text"></td>
                <td><input type="text"></td>
                <td><input type="text"></td>
                <td><input type="date"></td>
                <td><input type="date"></td>
                <td><input type="date"></td>
                <td>
                    <select>
                        <option value="">Select</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                        <option value="E">E</option>
                    </select>
                </td>
                <td><input type="text"></td>
                <td>
                    <select>
                        <option value="">Select</option>
                        <option value="ND">ND</option>
                        <option value="SDR">SDR</option>
                        <option value="NF">NF</option>
                        <option value="OBS">OBS</option>
                    </select>
                </td>
                <td>
                    <select>
                        <option value="">Select</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </td>
            `;
        }
    </script>
</body>

</html>