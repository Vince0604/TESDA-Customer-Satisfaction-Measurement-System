<!DOCTYPE html>
<html lang="tl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TESDA Client Satisfaction Measurement Form</title>
  <link rel="stylesheet" href="../style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f9f9f9;
      padding: 20px;
      color: #333;
    }

    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      max-width: 1000px;
      margin: auto;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .form-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 2rem;
    }

    .form-header img {
      height: 60px;
      object-fit: contain;
    }

    .form-header h1 {
      font-size: 20px;
      font-weight: 600;
      margin: 0;
    }

    .form-meta {
      margin-left: auto;
      text-align: right;
      font-size: 14px;
    }

    .intro-heading {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .intro-text {
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 20px;
    }

    .form {
      font-size: 14px;
    }

    .form-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 20px;
    }

    .form-group {
      flex: 1;
      min-width: 200px;
    }

    .form-group label {
      display: block;
      font-weight: 500;
      margin-bottom: 6px;
    }

    .input, .textarea, select {
      width: 100%;
      padding: 8px 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .form-inline, .form-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .form-inline label, .form-grid label {
      display: flex;
      align-items: center;
      gap: 5px;
      font-weight: normal;
    }

    .section-title {
      margin-top: 30px;
      margin-bottom: 10px;
      font-size: 16px;
      font-weight: 600;
      color: #2b6cb0;
    }

    hr {
      margin: 30px 0;
      border: none;
      border-top: 1px solid #ddd;
    }

    .rating-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .rating-table th, .rating-table td {
      border: 1px solid #ccc;
      padding: 6px 8px;
      text-align: center;
      font-size: 13px;
    }

    .rating-table th {
      background-color: #f1f5f9;
      font-weight: 600;
    }

    .rating-table td:first-child {
      text-align: left;
      font-weight: 500;
    }

    textarea {
      resize: vertical;
    }

    .print-btn {
      margin-bottom: 20px;
      text-align: right;
    }

    .print-btn button {
      background-color: #2b6cb0;
      color: white;
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
    }

    .print-btn button:hover {
      background-color: #1e4e8c;
    }

    strong {
      font-weight: 600;
    }
  </style>
</head>
<body class="body">

<!-- 🖨️ Print Button -->
<div class="print-btn">
  <button onclick="printForm()">🖨️ Print</button>
</div>

<!-- Form starts here -->
<div class="form-container" id="formToPrint">
  <div class="form-header">
    <img src="../assets/Untitled design.png" alt="TESDA Logo" />
    <h1>TESDA Client Satisfaction Measurement Form</h1>
    <div class="form-meta">
      <div><strong>Control No:</strong> ________________________</div>
      <div><strong>Date:</strong> ________________________</div>
    </div>
  </div>

  <div class="form-intro">
    <h2 class="intro-heading">Help us improve our processes and services</h2>
    <p class="intro-text">
      Client Satisfaction Measurement (CSM) aims to monitor the public’s experience in transacting with government offices.
      Your feedback regarding your recent transaction will help us improve and enhance our public service.
      Any personal information you share will remain confidential.
      You may also choose not to answer this survey.
    </p>
  </div>

  <form class="form">
    <div class="form-row">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" class="input" />
      </div>
      <div class="form-group">
        <label>Age</label>
        <input type="number" class="input" />
      </div>
      <div class="form-group">
        <label>Sex</label>
        <input type="text" class="input" />
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Region</label>
        <input type="text" class="input" />
      </div>
      <div class="form-group">
        <label>Office</label>
        <input type="text" class="input" />
      </div>
    </div>

    <div class="form-group">
      <label>Nature of Transaction</label>
      <div class="form-inline">
        <label><input type='checkbox'> Inquiry</label>
        <label><input type='checkbox'> Complaint</label>
      </div>
    </div>

    <div class="form-group">
      <label>Type of Client</label>
      <div class="form-inline">
        <label><input type='checkbox'> Citizen</label>
        <label><input type='checkbox'> Business</label>
        <label><input type='checkbox'> Government</label>
      </div>
    </div>

    <div class="form-group">
      <label>Type of Service</label>
      <div class="form-grid">
        <label><input type='checkbox'> Assessment and Certification</label>
        <label><input type='checkbox'> Program Registration</label>
        <label><input type='checkbox'> Training</label>
        <label><input type='checkbox'> Scholarship</label>
        <label><input type='checkbox'> Administrative</label>
        <label><input type='checkbox'> Others</label>
      </div>
    </div>

    <hr />

    <div class="section">
      <h2 class="section-title">Citizens Charter</h2>
      <p><strong>Instructions:</strong> Please select your answer to the following questions regarding the Citizen's Charter (CC).</p>

      <p><strong>CC1:</strong> Which of the following describes your knowledge about the Citizens Charter?</p>
      <label><input type='checkbox'> I know the Citizens Charter and I saw it in the office I visited.</label><br />
      <label><input type='checkbox'> I know the Citizens Charter but I did not see it in the office I visited.</label><br />
      <label><input type='checkbox'> I learned about the Citizens Charter by seeing it in the office.</label><br />
      <label><input type='checkbox'> I don't know what a Citizens Charter is and I didn't see one at the office I went to.</label>

      <p><strong>CC2:</strong> If aware of the Citizens Charter, is it...</p>
      <label><input type='checkbox'> Easy to see</label><br />
      <label><input type='checkbox'> Somewhat easy to see</label><br />
      <label><input type='checkbox'> Hard to see</label><br />
      <label><input type='checkbox'> Not Seen</label><br />
      <label><input type='checkbox'> N/A</label>

      <p><strong>CC3:</strong> How helpful was the Citizens Charter in your transaction?</p>
      <label><input type='checkbox'> Very helpful</label><br />
      <label><input type='checkbox'> Helpful</label><br />
      <label><input type='checkbox'> Not helpful</label><br />
      <label><input type='checkbox'> N/A</label>
    </div>

    <hr />

    <div class="rating-table-wrapper">
      <h2 class="section-title">Service Quality Dimensions (SQD)</h2>
      <p><strong>Instructions:</strong> Encircle the number that best corresponds to your experience with each of the following statements.</p>
      <table class="rating-table">
        <thead>
          <tr>
            <th>Statement</th>
            <th>😊<br>5</th>
            <th>🙂<br>4</th>
            <th>😐<br>3</th>
            <th>🙁<br>2</th>
            <th>😠<br>1</th>
            <th>❓<br>0</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>1. I was satisfied with the service I received from the office I visited.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>2. The time I spent processing my transaction was reasonable.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>3. The office complied with the required documents based on the information provided.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>4. The steps in the process, including payment, were easy and simple.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>5. I easily obtained information about my transaction from the office or its website.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>6. I paid a reasonable amount for my transaction. (If free, choose N/A)</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>7. I felt that everyone was treated fairly and equally.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>8. The staff treated me with respect and were willing to help.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
          <tr><td>9. I received the required service, or if denied, it was clearly explained.</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        </tbody>
      </table>
    </div>

    <hr />

    <div class="section">
      <h2 class="section-title">Suggestions</h2>
      <textarea class="input textarea" rows="4"></textarea>
      <p><strong>Email:</strong> ___________________________________________</p>
      <p><strong>TESDA Employee:</strong> ________________________________</p>
    </div>
  </form>
</div>

<!-- Print Script -->
<script>
function printForm() {
  const form = document.getElementById("formToPrint");
  html2canvas(form, { scale: 2 }).then(canvas => {
    const imgData = canvas.toDataURL("image/png");
    const win = window.open("", "_blank");
    win.document.write(`
      <html>
        <head><title>Print Form</title></head>
        <body style="margin:0; text-align:center;">
          <img src="${imgData}" style="width:100%;" />
          <script>
            window.onload = () => {
              window.print();
              window.onafterprint = () => window.close();
            };
          <\/script>
        </body>
      </html>
    `);
    win.document.close();
  });
}
</script>

</body>
</html>
