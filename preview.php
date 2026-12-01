<?php 
session_start();
try{
$conn = new PDO ('mysql:host=127.0.0.1;dbname=summon;', 'root', '');

} catch (PDOexception $e) {

    die("It did not work");
}
if (!isset($_SESSION['case_number'])) {
  header("Location: http://localhost/summon/summon.php");
}

date_default_timezone_set('Asia/Kolkata');

// Get only the current date in dd mm yyyy format
$date = date('d.m.Y');

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Summons to Witness - <?php echo $_SESSION['case_number']; ?></title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #e5e7eb;
      font-family: "Times New Roman", Times, serif;
      color: #000000;
      display: flex;
      justify-content: center;
      padding: 24px 12px;
    }

    /* A4 Page Container */
    .a4-page {
      width: 210mm;
      min-height: 297mm;
      background: #ffffff;
      padding: 14mm 18mm;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.12);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    /* Individual Summons Copy (2 copies per page separated by dashed cut line) */
    .summons-copy {
      padding: 6mm 0;
    }

    .cut-line {
      border: none;
      border-top: 1px dashed #666666;
      margin: 6mm 0;
    }

    .header {
      text-align: center;
      margin-bottom: 14px;
    }

    .case-no {
      font-size: 15px;
      font-weight: bold;
      margin-bottom: 4px;
    }

    .title {
      font-size: 16px;
      font-weight: bold;
      text-decoration: underline;
      letter-spacing: 0.5px;
      margin-bottom: 6px;
    }

    .parties {
      font-size: 15px;
      font-weight: bold;
    }

    .recipient-block {
      margin-top: 14px;
      margin-bottom: 14px;
      font-size: 14.5px;
      line-height: 1.45;
    }

    .recipient-details {
      padding-left: 28px;
    }

    .body-text {
      font-size: 14.5px;
      line-height: 1.6;
      text-align: justify;
      text-indent: 36px;
      margin-bottom: 12px;
    }

    .issue-line {
      font-size: 14.5px;
      line-height: 1.5;
      text-indent: 36px;
      margin-bottom: 12px;
    }

    .forward-line {
      font-size: 14.5px;
      line-height: 1.5;
      text-indent: 36px;
      margin-bottom: 26px;
    }

    .signature-row {
      display: flex;
      justify-content: flex-end;
      align-items: flex-end;
      margin-top: 18px;
    }

    .signature-block {
      text-align: center;
      font-size: 14.5px;
      font-weight: bold;
      line-height: 1.35;
      min-width: 170px;
    }

    /* Floating Print Button (Top Right Corner) */
    .print-btn {
      position: fixed;
      top: 20px;
      right: 24px;
      z-index: 1000;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background-color: #1e293b;
      color: #ffffff;
      border: 1px solid #334155;
      border-radius: 8px;
      padding: 10px 18px;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
      transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .print-btn:hover {
      background-color: #0f172a;
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.24);
    }

    .print-btn:active {
      transform: translateY(0);
    }

    /* Print optimization */
    @media print {
      .no-print {
        display: none !important;
      }
      body {
        background: none;
        padding: 0;
      }
      .a4-page {
        box-shadow: none;
        margin: 0;
        width: 100%;
        min-height: auto;
        padding: 10mm 15mm;
      }
    }
  </style>
</head>
<body>

  <!-- Floating Print Action Button -->
  <button type="button" class="print-btn no-print" onclick="window.print()">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
    </svg>
    Print Document
  </button>

  <div class="a4-page">

    <!-- FIRST COPY (TOP HALF) -->
    <div class="summons-copy">
      <div class="header">
        <div class="case-no">Case Number:- <?php echo $_SESSION['case_number']; ?></div>
        <div class="title">SUMMONS TO WITNESS</div>
        <div class="title">*** COURT COPY (TO BE RETURNED TO COURT)***</div>
        <div class="parties">State of Assam -Vs- <?php echo $_SESSION['accused_name']; ?> </div>
      </div>

      <div class="recipient-block">
        <div>To,</div>
        <div class="recipient-details">
          <?php echo $_SESSION['witness_name']; ?>,<br />
          <?php echo $_SESSION['witness_address']; ?>
        </div>
      </div>

      <p class="body-text">
        You are hereby directed to appear before the Court of the undersigned on
        <strong><?php echo $_SESSION['next_date']; ?> at 10 a.m.</strong> positively to adduce evidence in connection with above
        referred case.
      </p>

      <p class="issue-line">
        Given under my hand and seal of the Court this day of <strong><?php echo $date; ?></strong>.
      </p>

      <p class="forward-line">
        Forwarded to <?php echo $_SESSION['through_ps']; ?> for causing service &amp; return before
        the date fixed.
      </p>

      <div class="signature-row">
        <div class="signature-block">
          <br>Sessions Judge<br />
          Tinsukia
        </div>
      </div>
    </div>

    <hr class="cut-line" />

    <!-- SECOND COPY (BOTTOM HALF) -->
    <div class="summons-copy">
      <div class="header">
        <div class="case-no">Case Number:- <?php echo $_SESSION['case_number']; ?></div>
        <div class="title">SUMMONS TO WITNESS</div>
        <div class="title">*** WITNESS COPY (TO BE SERVED TO RECIPIENT/NOTICEE) ***</div>
                <div class="parties">State of Assam -Vs- <?php echo $_SESSION['accused_name']; ?></div>
      </div>

      <div class="recipient-block">
        <div>To,</div>
        <div class="recipient-details">
          <?php echo $_SESSION['witness_name']; ?>,<br />
          <?php echo $_SESSION['witness_address']; ?>
        </div>
      </div>

      <p class="body-text">
        You are hereby directed to appear before the Court of the undersigned on
        <strong><?php echo $_SESSION['next_date']; ?> at 10 a.m.</strong> positively to adduce evidence in connection with above
        referred case.
      </p>

      <p class="issue-line">
        Given under my hand and seal of the Court this day of <strong><?php echo $date; ?></strong>.
      </p>

      <p class="forward-line">
        Forwarded to <?php echo $_SESSION['through_ps']; ?> for causing service &amp; return before
        the date fixed.
      </p>

      <div class="signature-row">
        <div class="signature-block">
          <br>Sessions Judge<br />
          Tinsukia
        </div>
      </div>
    </div>

  </div>
<?php session_destroy(); ?>
</body>
</html>