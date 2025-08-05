<?php
// print_feedback_form.php
$control_no = 'CTRL-' . strtoupper(substr(md5(uniqid()), 0, 6));
$date_filled = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="tl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TESDA Client Satisfaction Measurement Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      margin: 0;
      padding: 20px;
    }
    .language-selector {
      text-align: right;
      margin-bottom: 15px;
    }
    .form-container {
      background: #fff;
      max-width: 1100px;
      margin: auto;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .form-header h1 {
      text-align: center;
      margin-bottom: 10px;
    }
    .form-meta {
      display: flex;
      justify-content: space-between;
      font-size: 14px;
      margin-bottom: 20px;
    }
    .form-intro {
      background: #eaf4ff;
      padding: 10px;
      border-left: 4px solid #2b6cb0;
      margin-bottom: 20px;
    }
    .form-row {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      margin-bottom: 15px;
    }
    .form-group {
      flex: 1;
      min-width: 200px;
    }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    /* Underlined input fields */
    input[type="text"],
    input[type="number"],
    input[type="email"],
    select {
      width: 100%;
      border: none;
      border-bottom: 1px solid #333;
      padding: 6px;
      font-size: 14px;
      background: transparent;
    }
    input:focus, select:focus {
      outline: none;
      border-bottom: 2px solid #2b6cb0;
    }
    /* Textarea remains boxed */
    .textarea {
      width: 100%;
      border: 1px solid #ccc;
      padding: 8px;
      min-height: 70px;
      font-size: 14px;
    }
    .form-inline label {
      margin-right: 15px;
    }
    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 10px;
    }
    hr {
      margin: 20px 0;
    }
    .rating-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }
    .rating-table th, .rating-table td {
      border: 1px solid #ccc;
      text-align: center;
      padding: 8px;
    }
    .rating-table th {
      background: #f0f0f0;
    }
    .cc-question {
      margin-top: 10px;
      font-weight: bold;
    }
    .form-actions {
      text-align: center;
      margin-top: 20px;
    }
    .form-actions button {
      background: #2b6cb0;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      border-radius: 4px;
      cursor: pointer;
    }
    .form-actions button:hover {
      background: #1e4f91;
    }
  </style>
</head>
<body>

  <!-- Language Selector -->
  <div class="language-selector">
    <select id="languageSelector" class="input">
      <option value="tl" selected>🇵🇭 Tagalog</option>
      <option value="en">🇬🇧 English</option>
      <option value="ceb">🇨🇵 Cebuano</option>
    </select>
  </div>

  <div class="form-container" id="formContainer">
    <div class="form-header">
      <h1 data-translate="form_title">TESDA Client Satisfaction Measurement Form</h1>
      <div class="form-meta">
        <div><span data-translate="control_no">Control No.</span>: <span id="controlDisplay"><?php echo $control_no; ?></span></div>
        <div><span data-translate="date">Date</span>: <span id="dateDisplay"><?php echo $date_filled; ?></span></div>
        <input type="hidden" name="control_no" id="control_no" value="<?php echo $control_no; ?>" />
        <input type="hidden" name="date_filled" id="date_filled" value="<?php echo $date_filled; ?>" />
      </div>
    </div>

    <!-- Intro Section -->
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

      <!-- FULL NAME, AGE, SEX -->
      <div class="form-row">
        <div class="form-group">
          <label for="name" data-translate="name">Full Name (Optional)</label>
          <input type="text" id="name" name="name" />
        </div>
        <div class="form-group">
          <label for="age" data-translate="age">Age</label>
          <input type="number" id="age" name="age" />
        </div>
        <div class="form-group">
          <label for="sex" data-translate="sex">Sex</label>
          <select id="sex" name="sex" required>
            <option disabled selected value="" data-translate="sex">Select</option>
            <option value="Male" data-translate="male">Male</option>
            <option value="Female" data-translate="female">Female</option>
          </select>
        </div>
      </div>

      <!-- REGION & OFFICE -->
      <div class="form-row">
        <div class="form-group">
          <label for="region" data-translate="region">Region</label>
          <select id="region" name="region" required>
            <option disabled selected value="" data-translate="select_region">Select Region</option>
            <option value="Region VII - Central Visayas">Region VII - Central Visayas</option>
          </select>
        </div>
        <div class="form-group">
          <label for="office" data-translate="office">Office</label>
          <select id="office" name="office" required>
            <option disabled selected value="" data-translate="select_office">Select Office</option>
            <option>Provincial Office - Bohol</option>
            <option>PTC - Inabanga</option>
            <option>PTC - Bilar</option>
            <option>PTC - Pilar</option>
            <option>PTC - Tubigon</option>
            <option>PTC - Jagna</option>
          </select>
        </div>
      </div>

      <!-- ✅ Nature of Transaction -->
      <div class="form-group">
        <label data-translate="transaction_nature">Nature of Transaction</label>
        <div class="form-inline">
          <label><input type="checkbox" name="nature_transaction[]" value="Inquiry" /> <span data-translate="transaction_inquiry">Inquiry</span></label>
          <label><input type="checkbox" name="nature_transaction[]" value="Complaint" /> <span data-translate="transaction_complaint">Complaint</span></label>
        </div>
      </div>

      <!-- ✅ Type of Client -->
      <div class="form-group">
        <label data-translate="client_type">Type of Client</label>
        <div class="form-inline">
          <label><input type="checkbox" name="kliyente[]" value="Citizen" /> <span data-translate="client_citizen">Citizen</span></label>
          <label><input type="checkbox" name="kliyente[]" value="Business" /> <span data-translate="client_business">Business</span></label>
          <label><input type="checkbox" name="kliyente[]" value="Government" /> <span data-translate="client_government">Government</span></label>
        </div>
      </div>

      <!-- ✅ Type of Service -->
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

      <!-- ✅ Citizens Charter -->
      <div class="section">
        <h2 data-translate="section_b">Citizens Charter</h2>
        <p data-translate="section_b_instruction">Please select your answer to the following questions regarding the Citizen's Charter (CC). The Citizen's Charter is an official document that outlines the services provided by a government agency or office. It includes the required documents, applicable fees, and the overall processing time.</p>
        
        <p data-translate="cc1_question" class="cc-question">CC1. Which of the following describes your knowledge about the Citizens Charter?</p>
        <div class="form-list">
          <label><input type="checkbox" name="cc1[]" value="1"/> <span data-translate="cc1_1">1. I know the Citizens Charter and I saw it in the office I visited.</span></label><br />
          <label><input type="checkbox" name="cc1[]" value="2"/> <span data-translate="cc1_2">2. I know the Citizens Charter but I did not see it in the office I visited.</span></label><br />
          <label><input type="checkbox" name="cc1[]" value="3"/> <span data-translate="cc1_3">3. I learned about the Citizens Charter by seeing it in the office.</span></label><br />
          <label><input type="checkbox" name="cc1[]" value="4"/> <span data-translate="cc1_4">4. I don't know what a Citizens Charter is and I didn't see one at the office I went to.</span></label>
        </div>

        <p data-translate="cc2_question" class="cc-question">CC2. If aware of the Citizens Charter, is it...</p>
        <div class="form-list">
          <label><input type="checkbox" name="cc2[]" value="1"/> <span data-translate="cc2_1">1. Easy to see</span></label><br />
          <label><input type="checkbox" name="cc2[]" value="2"/> <span data-translate="cc2_2">2. Somewhat easy to see</span></label><br />
          <label><input type="checkbox" name="cc2[]" value="3"/> <span data-translate="cc2_3">3. Hard to see</span></label><br />
          <label><input type="checkbox" name="cc2[]" value="4"/> <span data-translate="cc2_4">4. Not Seen</span></label><br />
          <label><input type="checkbox" name="cc2[]" value="5"/> <span data-translate="cc2_5">5. N/A</span></label>
        </div>

        <p data-translate="cc3_question" class="cc-question">CC3. How helpful was the Citizens Charter in your transaction?</p>
        <div class="form-list">
          <label><input type="checkbox" name="cc3[]" value="1"/> <span data-translate="cc3_1">1. Very helpful</span></label><br />
          <label><input type="checkbox" name="cc3[]" value="2"/> <span data-translate="cc3_2">2. Helpful</span></label><br />
          <label><input type="checkbox" name="cc3[]" value="3"/> <span data-translate="cc3_3">3. Not helpful</span></label><br />
          <label><input type="checkbox" name="cc3[]" value="4"/> <span data-translate="cc3_4">4. N/A</span></label>
        </div>
      </div>

      <hr />

      <!-- ✅ Service Quality Dimensions -->
      <div class="rating-table-wrapper">
        <h2 class="section-title">Service Quality Dimensions</h2>
        <p class="section-instruction" data-translate="sqd_instruction">For SQD 0–8, select the column that best corresponds to your answer.</p>
        <table class="rating-table">
          <thead>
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
          <tbody>
            <?php
              for ($i = 0; $i <= 8; $i++) {
                echo "<tr>";
                echo "<td class='text-left p-2'>".($i==0 ? "0. I was satisfied with the service I received from the office I visited." : "$i. SQD Question")."</td>";
                for ($j = 5; $j >= 0; $j--) {
                  echo "<td><input type='radio' name='sqd$i' value='$j'></td>";
                }
                echo "</tr>";
              }
            ?>
          </tbody>
        </table>
      </div>

      <hr />

      <!-- ✅ Suggestions -->
      <div class="section">
        <h2 data-translate="section_d">Mga Suhestiyon</h2>
        <div class="form-group">
          <label data-translate="suggestions_label">Mga suhestiyon (opsyonal)</label>
          <textarea name="suggestions" class="textarea"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label data-translate="email">Email address (opsyonal)</label>
            <input type="email" name="email" />
          </div>
          <div class="form-group">
            <label data-translate="tesda_employee">Empleyado ng TESDA</label>
            <input type="text" name="tesda_employee" />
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
