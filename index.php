<!DOCTYPE html>
<html lang="tl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TESDA Client Satisfaction Measurement Form</title>
  <link rel="stylesheet" href="style.css">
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
    <select id="sex" name="sex" class="input" required>
      <option disabled selected value="" data-translate="sex">Select</option>
      <option value="Male" data-translate="male">Male</option>
      <option value="Female" data-translate="female">Female</option>
    </select>
  </div>
</div>

<!-- Second row: Region, Office -->
<div class="form-row">
  <!-- Region -->
  <div class="form-group">
    <label for="region" data-translate="region">Region</label>
    <select id="region" name="region" required class="input">
      <option disabled selected value="" data-translate="select_region">Select Region</option>
          <option value="Region VII - Central Visayas">Region VII - Central Visayas</option>
    </select>
  </div>

  <!-- Office -->
  <div class="form-group">
    <label for="office" data-translate="office">Office</label>
    <select id="office" name="office" required class="input">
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
        <h2 data-translate="section_b">Citizens Charter</h2>
        <p data-translate="section_b_instruction">Please select your answer to the following questions regarding the Citizen's Charter (CC). The Citizen's Charter is an official document that outlines the services provided by a government agency or office. It includes the required documents, applicable fees, and the overall processing time.</p>
        <p data-translate="cc1_question" class="cc-question">CC1. Which of the following describes your knowledge about the Citizens Charter?</p>
        <div class="form-list">
        <label><input type="checkbox" name="cc1[]" value="1"/><span data-translate="cc1_1" > 1. I know the Citizens Charter and I saw it in the office I visited.</label><br />
        <label><input type="checkbox" name="cc1[]" value="2"/><span data-translate="cc1_2" > 2. I know the Citizens Charter but I did not see it in the office I visited.</label><br />
        <label><input type="checkbox" name="cc1[]" value="3"/><span data-translate="cc1_3" > 3. I learned about the Citizens Charter by seeing it in the office.</label><br />
        <label><input type="checkbox" name="cc1[]" value="4"/><span data-translate="cc1_4" > 4. I don't know what a Citizens Charter is and I didn't see one at the office I went to.I do not know what the Citizens Charter is. (Choose "N/A" in CC2 and CC3).</label>
        </div>

        <p data-translate="cc2_question" class="cc-question">CC2. If aware of the Citizens Charter, is it...</p>
        <div class="form-list">
        <label><input type="checkbox" name="cc2[]" value="1"/><span data-translate="cc2_1" > 1. Easy to see</label><br />
        <label><input type="checkbox" name="cc2[]" value="2"/><span data-translate="cc2_2" > 2. Somewhat easy to see</label><br />
        <label><input type="checkbox" name="cc2[]" value="3"/><span data-translate="cc2_3" > 3. Hard to see</label><br />
        <label><input type="checkbox" name="cc2[]" value="4"/><span data-translate="cc2_4" > 4. Not Seen</label><br />
        <label><input type="checkbox" name="cc2[]" value="5"/><span data-translate="cc2_5" > 5. N/A</label>
      </div>

        <p data-translate="cc3_question" class="cc-question">CC3. How helpful was the Citizens Charter in your transaction?</p>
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
        <p class="section-instruction" data-translate="sqd_instruction">For SQD 0–8, select the column that best corresponds to your answer.</p>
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
        <h2 data-translate="section_d">Mga Suhestiyon</h2>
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

  
  <script>
    const translations = {   en: {
      form_title: "TESDA Client Satisfaction Measurement Form",
      form_intro: "Help us improve our processes and services.",
      form_about: "Client Satisfaction Measurement (CSM) aims to monitor the public’s experience in transacting with government offices. Your feedback regarding your recent transaction will help us improve and enhance our public service. Any personal information you share will remain confidential. You may also choose not to answer this survey.",
      select_language: "Select Language",
      region: "Region",
      select_region: "Select Region",
      office: "Office",
      select_office: "Select Office",
      male: "Male",
      female: "Female",
      transaction_nature: "Nature of Transaction",
      transaction_inquiry: "Inquiry",
      transaction_complaint: "Complaint",
      client_type: "Type of Client",
      client_citizen: "Citizen",
      client_business: "Business",
      client_government: "Government",
      service_type: "Type of Service",
      service_type: "Type of Service",
      assessment: "Assessment and Certification",
      registration: "Program Registration",
      training: "Training",
      scholarship: "Scholarship",
      admin: "Administrative",
      others: "Others",
      control_no: "Control No.",
      date: "Date",
      age: "Age",
      name: "Name (Optional)",
      sex: "Sex",
      assessment: "Assessment and Certification",
      registration: "Program Registration",
      training: "Training",
      scholarship: "Scholarship",
      admin: "Administrative",
      others: "Others",
      section_b: "Citizens Charter",
      section_b_instruction: "Please select your answer to the following questions regarding the Citizen's Charter (CC). The Citizen's Charter is an official document that outlines the services provided by a government agency or office. It includes the required documents, applicable fees, and the overall processing time.",
      cc1_question: "CC1. Which of the following describes your knowledge about the Citizens Charter?",
      cc1_1: "1. I know the Citizens Charter and I saw it in the office I visited.",
      cc1_2: "2. I know the Citizens Charter but I did not see it in the office I visited.",
      cc1_3: "3. I learned about the Citizens Charter by seeing it in the office.",
      cc1_4: "4. I do not know what the Citizens Charter is and I didn't see one at the office I went to.I do not know what the Citizens Charter is. (Choose 'N/A' in CC2 and CC3). ",
      cc2_question: "CC2. If aware of the Citizens Charter, is it...",
      cc2_1: "1. Easy to see",
      cc2_2: "2. Somewhat easy to see",
      cc2_3: "3. Hard to see",
      cc2_4: "4. Not seen",
      cc2_5: "5. N/A",
      cc3_question: "CC3. How helpful was the Citizens Charter in your transaction:",
      cc3_1: "1. Very helpful",
      cc3_2: "2. Helpful",
      cc3_3: "3. Not helpful",
      cc3_4: "4. N/A",
      section_c: "Service Quality Dimensions",
      sqd_instruction: "For SQD 0–8, please select the column that best corresponds to your answer.",
      statement: "Statement",
      rate_5: "Strongly Agree",
      rate_4: "Agree",
      rate_3: "Neutral",
      rate_2: "Disagree",
      rate_1: "Strongly Disagree",
      rate_0: "N/A",
      sqd0_label: "0. I was satisfied with the service I received from the office I visited.",
      sqd1_label: "1. The time I spent processing my transaction was reasonable.",
      sqd2_label: "2. The office complied with the required documents based on the information provided.",
      sqd3_label: "3. The steps in the process, including payment, were easy and simple.",
      sqd4_label: "4. I easily obtained information about my transaction from the office or its website.",
      sqd5_label: "5. I paid a reasonable amount for my transaction. (If the service was free, choose N/A)",
      sqd6_label: "6. I felt that everyone was treated fairly and equally.",
      sqd7_label: "7. The staff treated me with respect and were willing to help.",
      sqd8_label: "8. I received the required service, or if denied, it was clearly explained.",
      section_d: "IV. Suggestions",
      suggestions_label: "Suggestions (Optional)",
      email: "Email address (Optional)",
      tesda_employee: "TESDA Employee",
      submit_button: "Submit"
    },
    tl: {
      form_title: "TESDA Client Satisfaction Measurement Form",
      form_intro: "Tulungan mo kami mas mapabuti ang aming mga proseso at serbisyo.",
      form_about: "Ang Client Satisfaction Measurement (CSM) ay naglalayong masubaybayan ang karanasan ng taumbayan hinggil sa kanilang pakikitransaksyon sa mga tanggapan ng gobyerno. Makakatulong ang inyong kasagutan ukol sa inyong naging karanasan sa kakatapos lamang ng transaksyon, upang mas mapabut at lalong mapahusay ang aming serbisyo publiko. Ang personal na impormasyon na iyong ibabahagi ay mananatiling kumpidensyal. Maari ring piliin na hindi sagutan ang surbey na ito.",
      select_language: "Pumili ng Wika",
      region: "Rehiyon",
      select_region: "Pumili ng Rehiyon",
      office: "Opisina",
      select_office: "Pumili ng Opisina",
      male: "Lalaki",
      female: "Babae",
      transaction_nature: "Uri ng Transaksyon",
      transaction_inquiry: "Pagtatanong",
      transaction_complaint: "Reklamo",
      client_type: "Uri ng Kliyente",
      client_citizen: "Mamamayan",
      client_business: "Negosyo",
      client_government: "Gobyerno",
      service_type: "Uri ng Serbisyo",
      assessment: "Assessment at Certification",
      registration: "Rehistrasyon ng Programa",
      training: "Pagsasanay",
      scholarship: "Scholarship",
      admin: "Administratibo",
      others: "Iba pa",
      control_no: "Control No.",
      date: "Petsa",
      age: "Edad",
      name: "Pangalan (Opsyonal)",
      sex: "Kasarian",
      assessment: "Assessment at Certification",
      registration: "Rehistrasyon ng Programa",
      training: "Pagsasanay",
      scholarship: "Scholarship",
      admin: "Administratibo",
      others: "Iba pa",
      section_b: "Citizens Charter",
      section_b_instruction: "Piliin ang iyong sagot sa mga sumusunod na katarungan tungkol sa CItizen's Charter (CC). Ito ay isang opisyal na dokumento na naglalaman ng mga serbisyo sa isang ahensya/opisina ng gobyerno, makikita rito ang mga kinakailangan na dokumento, kaukulang bayarin, at pangkabuuang oras ng pagproseso.",
      cc1_question: "CC1. Alin sa mga sumusunod ang naglalarawan ng iyong kaalaman sa Citizens Charter?",
      cc1_1: "1. Alam ko ang Citizens Charter at nakita ko ito sa napuntahang opisina.",
      cc1_2: "2. Alam ko ang Citizens Charter pero hindi ko ito nakita sa napuntahang opisina.",
      cc1_3: "3. Nalaman ko ang Citizens Charter nang makita ko ito sa napuntahang opisina",
      cc1_4: "4. Hindi ko alam kung ano ang Citizens Charter...",
      cc2_question: "CC2. Kung alam ang Citizens Charter, masasabi mo ba na ito ay...",
      cc2_1: "1. Madaling makita",
      cc2_2: "2. Medyo madaling makita",
      cc2_3: "3. Mahirap makita",
      cc2_4: "4. Hindi nakita",
      cc2_5: "5. N/A",
      cc3_question: "CC3. Gaano nakatulong ang Citizens Charter sa transaksyon:",
      cc3_1: "1. Sobrang nakatulong",
      cc3_2: "2. Nakatulong naman",
      cc3_3: "3. Hindi nakatulong",
      cc3_4: "4. N/A",
      section_c: "Service Quality Dimensions",
      sqd_instruction: "Para sa SQD 0-8, piliin ang hanay na pinakaangkop sa iyong sagot.",
      statement: "Pahayag",
      rate_5: "Labis na sumasang-ayon",
      rate_4: "Sumasang-ayon",
      rate_3: "Walang Kinikilingan",
      rate_2: "Hindi sumasang-ayon",
      rate_1: "Lubos na hindi sumasang-ayon",
      rate_0: "N/A",
      sqd0_label: "0. Naisiyahan ako sa serbisyo na aking natanggap sa napuntahang tanggapan.",
      sqd1_label: "1. Makatwiran ang oras na aking ginugol para sa pagproseso ng aking transaksyon.",
      sqd2_label: "2. Ang opisinang ito ay sumunod sa mga kinakailangang dokumento na aking ipinasang batay sa impormasyong ibinigay.",
      sqd3_label: "3. Ang mga hakbang sa proseso, kasama na ang pagbabayad ay madali at simple lamang.",
      sqd4_label: "4. Mabilis at Madali akong nakakuha ng impormasyon tungkol sa aking transaksyon mula sa opisina o sa website nito.",
      sqd5_label: "5. Nagbayad ako ng makatwirang halaga para sa aking transaksyon. (Kung ang serbisyo ay ibinigay ng libre, maglagay ng tsek sa hanay ng N/A)",
      sqd6_label: "6. Pakiramdam ko ay patas ang opinyon sa lahat, o walang palakasan, sa aking transaksyon.",
      sqd7_label: "7. Magalang akong trinato ng mga tauhan, at (kung sakali akong humingi ng tulong) alam ko na sila ay handang tumulong sa akin.",
      sqd8_label: "8. Nakuha ko ang kinakailangang serbisyo mula sa tanggapan ng gobyerno, kung tinanggihan man, ito ay sapat na ipinaliwanag sa akin.",
      section_d: "Mga Suhestiyon",
      suggestions_label: "Mga suhestiyon (opsyonal)",
      email: "Email address (opsyonal)",
      tesda_employee: "Empleyado ng TESDA",
      submit_button: "I-Save"
    },
    ceb: {
      form_title: "TESDA Porma sa Pagsukod sa Kasatisfaksyon sa Kliyente",
      form_intro: "Tabangi kami nga mapalambo ang among mga proseso ug serbisyo.",
      form_about: "Ang Client Satisfaction Measurement (CSM) nagtumong sa pagsubay sa kasinatian sa publiko sa ilang pakigtransaksyon sa mga buhatan sa gobyerno.Ang imong feedback kabahin sa bag-o lang natapos nga transaksyon makatabang sa pagpaayo ug pagpalambo sa among serbisyo publiko. Ang personal nga impormasyon nga imong ipaambit magpabiling kumpidensyal. Opsyonal ang pag-apil—pwede nimo pilion nga dili motubag sa survey.",
      select_language: "Pagpili og Pinulongan",
      region: "Rehiyon",
      select_region: "Pilia ang Rehiyon",
      office: "Opisina",
      select_office: "Pilia ang Opisina",
      male: "Lalaki",
      female: "Babaye",
      transaction_nature: "Kinaiya sa Transaksyon",
      transaction_inquiry: "Pangutana",
      transaction_complaint: "Reklamo",
      client_type: "Klase sa Kliyente",
      client_citizen: "Mamamayan",
      client_business: "Negosyo",
      client_government: "Gobyerno",
      service_type: "Klase sa Serbisyo",
      assessment: "Pagsusi ug Sertipikasyon",
      registration: "Pagrehistro sa Programa",
      training: "Pagsasanay",
      scholarship: "Iskolarship",
      admin: "Administratibo",
      others: "Uban pa",
      control_no: "Kontrol No.",
      date: "Petsa",
      age: "Edad",
      name: "Ngalan (Opsyonal)",
      sex: "Sekso",
      assessment: "Pagsusi ug Sertipikasyon",
      registration: "Pagrehistro sa Programa",
      training: "Pagsasanay",
      scholarship: "Iskolarship",
      admin: "Administratibo",
      others: "Uban pa",
      section_b: "Citizens Charter",
      section_b_instruction: "Palihug pili-a ang imong tubag sa mosunod nga mga pangutana bahin sa Citizen's Charter (CC).Ang Citizen's Charter usa ka opisyal nga dokumento nga naglangkob sa mga serbisyo nga gitanyag sa usa ka ahensya o opisina sa gobyerno. Dinhi makita ang mga kinahanglanon nga dokumento, ang angay nga bayad, ug ang kinatibuk-ang oras sa pagproseso.",
      cc1_question: "CC1. Asa sa mga mosunod ang naghulagway sa imong kahibalo sa Citizens Charter?",
      cc1_1: "1. Kahibalo ko sa Citizens Charter ug akong nakita kini sa opisina nga akong gibisita.",
      cc1_2: "2. Kahibalo ko sa Citizens Charter apan wala nako kini nakita sa opisina nga akong gibisita.",
      cc1_3: "3. Nahibalo ko sa Citizens Charter tungod kay akong nakita kini sa opisina.",
      cc1_4: "4. Wala ko kahibalo unsa ang Citizens Charter...",
      cc2_question: "CC2. Kung kahibalo ka sa Citizens Charter, kini ba kay...",
      cc2_1: "1. Sayon ra makita",
      cc2_2: "2. Medyo sayon makita",
      cc2_3: "3. Lisod makita",
      cc2_4: "4. Wala nakita",
      cc2_5: "5. Dili magamit (N/A)",
      cc3_question: "CC3. Giunsa ka makatabang ang Citizens Charter sa imong transaksyon:",
      cc3_1: "1. Dako kaayo og natabang",
      cc3_2: "2. Nakatabang",
      cc3_3: "3. Wala makatabang",
      cc3_4: "4. Dili magamit (N/A)",
      section_c: "Sukod sa Kalidad sa Serbisyo",
      sqd_instruction: "Alang sa SQD 0–8, palihug pili-a ang kolum nga labing angay sa imong tubag.",
      statement: "Pahayag",
      rate_5: "Kaayo Nakasabot",
      rate_4: "Uyon",
      rate_3: "Neutro",
      rate_2: "Dili Uyon",
      rate_1: "Hugot nga Dili Uyon",
      rate_0: "N/A",
      sqd0_label: "0. Nalipay ko sa serbisyo nga akong nadawat sa opisina nga akong gibisita.",
      sqd1_label: "1. Makatarungan ang oras nga akong gigahin para sa pagproseso sa akong transaksyon.",
      sqd2_label: "2. Ang opisina misunod sa gikinahanglan nga dokumento base sa impormasyong gihatag.",
      sqd3_label: "3. Ang mga lakang sa proseso lakip ang bayad sayon ug yano lang.",
      sqd4_label: "4. Dali ra nako nakuha ang impormasyon bahin sa akong transaksyon gikan sa opisina o sa website niini.",
      sqd5_label: "5. Nabayaran nako ang makatarungan nga kantidad para sa akong transaksyon. (Kung libre ang serbisyo, tseki ang N/A)",
      sqd6_label: "6. Gibati nako nga patas ang pagtratar sa tanan, walay pabor-pabor.",
      sqd7_label: "7. Magalang ko nga gitratar sa mga kawani ug andam sila nga mutabang.",
      sqd8_label: "8. Nakadawat ko sa gikinahanglan nga serbisyo o kini gipatin-aw ug tarong kung kini gidili.",
      section_d: "Mga Suhestiyon",
      suggestions_label: "Mga suhestiyon (opsyonal)",
      email: "Email address (opsyonal)",
      tesda_employee: "Empleyado sa TESDA",
      submit_button: "I-Save"
    }
  };

    function setLanguage(lang) {
      document.querySelectorAll("[data-translate]").forEach(el => {
        const key = el.getAttribute("data-translate");
        if (translations[lang] && translations[lang][key]) {
          el.textContent = translations[lang][key];
        }
      });
      document.querySelectorAll("[data-placeholder]").forEach(el => {
        const key = el.getAttribute("data-placeholder");
        if (translations[lang] && translations[lang][key]) {
          el.placeholder = translations[lang][key];
        }
      });
    }

    document.addEventListener("DOMContentLoaded", () => {
      const languageSelector = document.getElementById("languageSelector");
      if (languageSelector) {
        languageSelector.addEventListener("change", () => {
          setLanguage(languageSelector.value);
        });
        // Set default language
        languageSelector.value = "en"; // or "ceb"
        setLanguage("en");
      }
    });




  function getTodayDate() {
  const today = new Date();
  const yyyy = today.getFullYear();
  const mm = String(today.getMonth() + 1).padStart(2, '0');
  const dd = String(today.getDate()).padStart(2, '0');
  return `${yyyy}-${mm}-${dd}`;
}

document.addEventListener("DOMContentLoaded", () => {
  const today = getTodayDate();
  document.getElementById("dateDisplay").textContent = today;
  document.getElementById("date_filled").value = today;

  const languageSelector = document.getElementById("languageSelector");
  if (languageSelector) {
    languageSelector.addEventListener("change", () => {
      setLanguage(languageSelector.value);
    });
    setLanguage(languageSelector.value); // Set default language
  }
});

  </script>

</body>
</html>
