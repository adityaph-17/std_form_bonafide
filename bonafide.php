<?php

use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'dompdf/autoload.inc.php';

if (isset($_POST['genboanf'])) {
    $srno = intval($_POST['enrollment']);

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "std_form_bonafide";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Query using srno
    $stmt = mysqli_prepare($conn, "SELECT * FROM stdform WHERE srno = ?");
    mysqli_stmt_bind_param($stmt, "i", $srno);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Generate PDF
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        date_default_timezone_set("Asia/Kolkata");
        $currentDate = date("d-m-Y");

      $html = '
      <div style="border: 2px solid black; padding: 30px; height: 90%; box-sizing: border-box;"></br>
        <div style="text-align: center;">
            <table width="100%">
                <tr>
                    <td width="15%" align="left">
                        <img src="Logo.jpg" width="80" height="80">
                    </td>
                    <td width="70%" align="center">
                        <h3>GOVT. POLYTECHNIC, JINTUR, DIST. PARBHANI</h3>
                        <p>Email: jinturpoly@rediffmail.com &nbsp;&nbsp; Website: www.gpjintur.in</p>
                        <p>MSBTE CODE - 0094 &nbsp;&nbsp; DTE CODE - 2019</p>
                    </td>
                    <td width="15%" align="right" style="font-size: 12px;">
                        Date: <strong>' . $currentDate . '</strong>
                    </td>
                </tr>
            </table><br>
            <hr><br>

            <h2><u>BONAFIDE CERTIFICATE</u></h2>
        </div>

        <div align="center"></br>
            <p style="font-size: 19px;">This is to certify that Mr./Ms. <strong>' . strtoupper($row['name']) . '</strong> is a bonafide student of Government Polytechnic, Jintur.</p>
<p style="font-size: 19px;">He/She is studying in the <strong>' . strtoupper($row['currentyear']) . ' year</strong> of <strong>' . ucfirst($row['course']) . ' Engineering</strong>.</p>
<p style="font-size: 19px;">This certificate is issued upon the student\'s request.</p>
        </div>

        <div align="left" style="margin-top: 110px; padding-left: 60px;">
            <p><strong>Principal</strong></p>
            <p><em>Government Polytechnic Jintur</em></p>
        </div>
        </div>
        ';


        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("BonafideCertificate_" . $row['name'] . ".pdf", ["Attachment" => 0]);
    } else {
        echo "<h1 style='color:red'>❌ Error: STUDENT NOT FOUND</h1>";
    }

    mysqli_close($conn);
}
?>