<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Printable TESDA Feedback Form</title>
  <link rel="stylesheet" href="./admin/style.css">
</head>
<body class="body">

  <!-- Language Selector -->
  <div class="language-selector">
    <select id="languageSelector" class="input">
      <option value="tl" selected>🇵🇭 Tagalog</option>
      <option value="en">🇬🇧 English</option>
      <option value="ceb">🇨🇵 Cebuano</option>
    </select>
  </div>



  <div class="form-container">
    <div class="form-header">
    <img src="./assets/Untitled design.png" alt="TESDA Logo" />
      <h1 data-translate="form_title">TESDA Client Satisfaction Measurement Form</h1>
      <div class="form-meta">
        <div><span data-translate="control_no">Control No.</span>: <span id="controlDisplay">________</span></div>
        <div><span data-translate="date">Date</span>: <span id="dateDisplay">________</span></div>
        <input type="hidden" name="control_no" id="control_no" />
        <input type="hidden" name="date_filled" id="date_filled" />
      </div>
    </div>


<!-- Form Introduction Section -->
<div class="form-intro">
    <h2 class="intro-heading" data-translate="form_intro">
      Help us improve our processes and services
    </h2>
    <p class="intro-text" data-translate="form_about">
      Client Satisfaction Measurement (CSM) aims to monitor the public’s experience in transacting with government offices.
      Your feedback regarding your recent transaction will help us improve and enhance our public service.
      Any personal information you share will remain confidential.
      You may also choose not to answer this survey.
    </p>
  </div>

    <form action="submit_feedback.php" method="POST" class="form">

<!-- Top section: Name, Age, Sex -->
<div class="form-row">
  <!-- Name -->
  <div class="form-group">
    <label for="name" data-translate="name">Full Name (Optional)</label>
    <input type="text" id="name" name="name" class="input" />
  </div>

  <!-- Age -->
  <div class="form-group">
    <label for="age" data-translate="age">Age</label>
    <input type="number" id="age" name="age" class="input" />
  </div>

  <!-- Sex (as dropdown) -->
  <div class="form-group">
    <label for="sex" data-translate="sex">Sex</label>
    <input type="text" id="sex" name="sex" class="input" />
  </div>
</div>

<!-- Second row: Region, Office -->
<div class="form-row">
  <!-- Region -->
  <div class="form-group">
    <label for="region" data-translate="region">Region</label>
    <input type="text" id="region" name="region" class="input" />
  </div>

  <!-- Office -->
  <div class="form-group">
    <label for="office" data-translate="office">Office</label>
    <input type="text" id="office" name="office" class="input" />
  </div>
</div>


      <!-- Nature of Transaction -->
      <div class="form-group">
        <label data-translate="transaction_nature">Nature of Transaction</label>
        <div class="form-inline">
          <label><input type="checkbox" name="nature_transaction[]" value="Inquiry" /> <span data-translate="transaction_inquiry">Inquiry</span></label>
          <label><input type="checkbox" name="nature_transaction[]" value="Complaint" /> <span data-translate="transaction_complaint">Complaint</span></label>
        </div>
      </div>


      <!-- Type of Client -->
      <div class="form-group">
        <label data-translate="client_type">Type of Client</label>
        <div class="form-inline">
          <label><input type="checkbox" name="kliyente[]" value="Citizen" /> <span data-translate="client_citizen">Citizen</span></label>
          <label><input type="checkbox" name="kliyente[]" value="Business" /> <span data-translate="client_business">Business</span></label>
          <label><input type="checkbox" name="kliyente[]" value="Government" /> <span data-translate="client_government">Government</span></label>
        </div>
      </div>

      <!-- Type of Service -->
      <div class="form-group">
        <label data-translate="service_type">Type of Service</label>
        <div class="form-grid">
        <label><input type="checkbox" name="service_type[]" value="Assessment and Certification" /><span data-translate="assessment">Assessment and Certification</span></label>
        <label><input type="checkbox" name="service_type[]" value="Program Registration" /><span data-translate="registration">Program Registration</span></label>
        <label><input type="checkbox" name="service_type[]" value="Training" /><span data-translate="training">Training</span></label>
        <label><input type="checkbox" name="service_type[]" value="Scholarship" /><span data-translate="scholarship">Scholarship</span></label>
        <label><input type="checkbox" name="service_type[]" value="Administrative" /><span data-translate="admin">Administrative</span></label>
        <label><input type="checkbox" name="service_type[]" value="Others" /><span data-translate="others">Others</span></label>
        </div>
      </div>

      <hr />

      <!-- Citizens Charter -->
      <div class="section">
        <h2 data-translate="section_b">II. Citizens Charter</h2>
        <p data-translate="section_b_instruction">Please select your answer to the following questions regarding the Citizen's Charter (CC). The Citizen's Charter is an official document that outlines the services provided by a government agency or office. It includes the required documents, applicable fees, and the overall processing time.</p>
        <p data-translate="cc1_question">CC1. Which of the following describes your knowledge about the Citizens Charter?</p>
        <div class="form-list">
        <label><input type="checkbox" name="cc1[]" value="1"/><span data-translate="cc1_1" > 1. I know the Citizens Charter and I saw it in the office I visited.</label><br />
        <label><input type="checkbox" name="cc1[]" value="2"/><span data-translate="cc1_2" > 2. I know the Citizens Charter but I did not see it in the office I visited.</label><br />
        <label><input type="checkbox" name="cc1[]" value="3"/><span data-translate="cc1_3" > 3. I learned about the Citizens Charter by seeing it in the office.</label><br />
        <label><input type="checkbox" name="cc1[]" value="4"/><span data-translate="cc1_4" > 4. I don't know what a Citizens Charter is and I didn't see one at the office I went to.I do not know what the Citizens Charter is. (Choose "N/A" in CC2 and CC3).</label>
        </div>

        <p data-translate="cc2_question">CC2. If aware of the Citizens Charter, is it...</p>
        <div class="form-list">
        <label><input type="checkbox" name="cc2[]" value="1"/><span data-translate="cc2_1" > 1. Easy to see</label><br />
        <label><input type="checkbox" name="cc2[]" value="2"/><span data-translate="cc2_2" > 2. Somewhat easy to see</label><br />
        <label><input type="checkbox" name="cc2[]" value="3"/><span data-translate="cc2_3" > 3. Hard to see</label><br />
        <label><input type="checkbox" name="cc2[]" value="4"/><span data-translate="cc2_4" > 4. Not Seen</label><br />
        <label><input type="checkbox" name="cc2[]" value="5"/><span data-translate="cc2_5" > 5. N/A</label>
      </div>

        <p data-translate="cc3_question">CC3. How helpful was the Citizens Charter in your transaction?</p>
        <div class="form-list">
        <label><input type="checkbox" name="cc3[]" value="1"/><span data-translate="cc3_1" > 1. Very helpful</label><br />
        <label><input type="checkbox" name="cc3[]" value="2"/><span data-translate="cc3_2" > 2. Helpful</label><br />
        <label><input type="checkbox" name="cc3[]" value="3"/><span data-translate="cc3_3" > 3. Not helpful</label><br />
        <label><input type="checkbox" name="cc3[]" value="4"/><span data-translate="cc3_4" > 4. N/A</label>
       </div>
      </div>

      <hr />

      <!-- Service Quality Dimensions -->
      <div class="rating-table-wrapper">
        <h2 class="section-title">Service Quality Dimensions</h2>
        <p class="section-instruction">For SQD 0–8, select the column that best corresponds to your answer.</p>
        <table class="rating-table">
        <thead class="bg-gray-200">
  <tr>
    <th class="p-2 text-left"><span data-translate="statement">Statement</span></th>
    <th>😊<br><span data-translate="rate_5">Strongly Agree</span></th>
    <th>🙂<br><span data-translate="rate_4">Agree</span></th>
    <th>😐<br><span data-translate="rate_3">Neutral</span></th>
    <th>🙁<br><span data-translate="rate_2">Disagree</span></th>
    <th>😠<br><span data-translate="rate_1">Strongly Disagree</span></th>
    <th>❓<br><span data-translate="rate_0">N/A</span></th>
  </tr>
</thead>

          <tbody class="bg-white">
            <!-- SQD Rows -->
            <!-- Repeat for sqd1 to sqd8 with corresponding names -->
            <tbody class="bg-white">
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd0_label">0. I was satisfied with the service I received from the office I visited.</td>
    <td><input type="radio" name="sqd0" value="5" /></td>
    <td><input type="radio" name="sqd0" value="4" /></td>
    <td><input type="radio" name="sqd0" value="3" /></td>
    <td><input type="radio" name="sqd0" value="2" /></td>
    <td><input type="radio" name="sqd0" value="1" /></td>
    <td><input type="radio" name="sqd0" value="0" /></td>

  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd1_label">1. The time I spent processing my transaction was reasonable.</td>
    <td><input type="radio" name="sqd1" value="5" /></td>
    <td><input type="radio" name="sqd1" value="4" /></td>
    <td><input type="radio" name="sqd1" value="3" /></td>
    <td><input type="radio" name="sqd1" value="2" /></td>
    <td><input type="radio" name="sqd1" value="1" /></td>
    <td><input type="radio" name="sqd1" value="0" /></td>
  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd2_label">2. The office complied with the required documents based on the information provided.</td>
    <td><input type="radio" name="sqd2" value="5" /></td>
    <td><input type="radio" name="sqd2" value="4" /></td>
    <td><input type="radio" name="sqd2" value="3" /></td>
    <td><input type="radio" name="sqd2" value="2" /></td>
    <td><input type="radio" name="sqd2" value="1" /></td>
    <td><input type="radio" name="sqd2" value="0" /></td>
  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd3_label">3. The steps in the process, including payment, were easy and simple.</td>
    <td><input type="radio" name="sqd3" value="5" /></td>
    <td><input type="radio" name="sqd3" value="4" /></td>
    <td><input type="radio" name="sqd3" value="3" /></td>
    <td><input type="radio" name="sqd3" value="2" /></td>
    <td><input type="radio" name="sqd3" value="1" /></td>
    <td><input type="radio" name="sqd3" value="0" /></td>
  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd4_label">4. I easily obtained information about my transaction from the office or its website.</td>
    <td><input type="radio" name="sqd4" value="5" /></td>
    <td><input type="radio" name="sqd4" value="4" /></td>
    <td><input type="radio" name="sqd4" value="3" /></td>
    <td><input type="radio" name="sqd4" value="2" /></td>
    <td><input type="radio" name="sqd4" value="1" /></td>
    <td><input type="radio" name="sqd4" value="0" /></td>
  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd5_label">5. I paid a reasonable amount for my transaction. <br><em>(If the service was free, choose N/A)</em></td>
    <td><input type="radio" name="sqd5" value="5" /></td>
    <td><input type="radio" name="sqd5" value="4" /></td>
    <td><input type="radio" name="sqd5" value="3" /></td>
    <td><input type="radio" name="sqd5" value="2" /></td>
    <td><input type="radio" name="sqd5" value="1" /></td>
    <td><input type="radio" name="sqd5" value="0" /></td>
  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd6_label">6. I felt that everyone was treated fairly and equally.</td>
    <td><input type="radio" name="sqd6" value="5" /></td>
    <td><input type="radio" name="sqd6" value="4" /></td>
    <td><input type="radio" name="sqd6" value="3" /></td>
    <td><input type="radio" name="sqd6" value="2" /></td>
    <td><input type="radio" name="sqd6" value="1" /></td>
    <td><input type="radio" name="sqd6" value="0" /></td>
  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd7_label">7. The staff treated me with respect and were willing to help.</td>
    <td><input type="radio" name="sqd7" value="5" /></td>
    <td><input type="radio" name="sqd7" value="4" /></td>
    <td><input type="radio" name="sqd7" value="3" /></td>
    <td><input type="radio" name="sqd7" value="2" /></td>
    <td><input type="radio" name="sqd7" value="1" /></td>
    <td><input type="radio" name="sqd7" value="0" /></td>
  </tr>
  <tr class="border-t">
  <td class="text-left p-2" data-translate="sqd8_label">8. I received the required service, or if denied, it was clearly explained.</td>
    <td><input type="radio" name="sqd8" value="5" /></td>
    <td><input type="radio" name="sqd8" value="4" /></td>
    <td><input type="radio" name="sqd8" value="3" /></td>
    <td><input type="radio" name="sqd8" value="2" /></td>
    <td><input type="radio" name="sqd8" value="1" /></td>
    <td><input type="radio" name="sqd8" value="0" /></td>
  </tr>
</tbody>
        </table>
      </div>

      <hr />

      <!-- Suggestions -->
      <div class="section">
        <h2 data-translate="section_d">IV. Mga Suhestiyon</h2>
        <div class="form-group">
          <label data-translate="suggestions_label">Mga suhestiyon (opsyonal)</label>
          <textarea name="suggestions" class="input textarea"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label data-translate="email">Email address (opsyonal)</label>
            <input type="email" name="email" class="input" />
          </div>
          <div class="form-group">
            <label data-translate="tesda_employee">Empleyado ng TESDA</label>
            <input type="text" name="tesda_employee" class="input" />
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button id="submitBtn" type="submit" data-translate="submit_button">I-Save</button>
      </div>
    </form>
  </div>


  </body>
</html>
