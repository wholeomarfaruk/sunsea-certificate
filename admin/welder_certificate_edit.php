<?php
include "inc/header.php";

if (!isset($_GET["student_id"]) || !ctype_digit((string) $_GET["student_id"])) {
    header("Location: students.php");
    exit;
}

$studentId = (int) $_GET["student_id"];
$studentResult = mysqli_query($db, "SELECT * FROM students WHERE id = $studentId");
$student = $studentResult ? mysqli_fetch_assoc($studentResult) : null;
if (!$student) {
    echo '<div class="alert alert-danger">Student not found.</div>';
    include "inc/footer.php";
    exit;
}
?>
<div class="page-heading">
    <h3>Edit Welder Certificate</h3>
    <p class="text-subtitle text-muted">Certificate form for <?php echo htmlspecialchars($student["full_name"], ENT_QUOTES, "UTF-8"); ?></p>
</div>
<section class="section">
    <div class="card">
        <div class="card-header"><h4 class="card-title mb-0">Student Information</h4></div>
        <div class="card-body"><div class="row">
            <div class="col-md-4 text-center mb-3"><img src="../upload/student/<?php echo htmlspecialchars($student["photo"], ENT_QUOTES, "UTF-8"); ?>" alt="Student Photo" class="img-fluid rounded-circle" style="width:140px;height:140px;object-fit:cover;"></div>
            <div class="col-md-8"><div class="row">
                <div class="col-md-6 form-group"><label>Student Name</label><input class="form-control" value="<?php echo htmlspecialchars($student["full_name"], ENT_QUOTES, "UTF-8"); ?>" disabled></div>
                <div class="col-md-6 form-group"><label>Date of Birth</label><input class="form-control" value="<?php echo htmlspecialchars($student["dob"], ENT_QUOTES, "UTF-8"); ?>" disabled></div>
                <div class="col-md-6 form-group"><label>Gender</label><input class="form-control" value="<?php echo htmlspecialchars($student["gender"], ENT_QUOTES, "UTF-8"); ?>" disabled></div>
                <div class="col-md-6 form-group"><label>Course</label><input class="form-control" value="<?php echo htmlspecialchars($student["course_name"], ENT_QUOTES, "UTF-8"); ?>" disabled></div>
                <div class="col-md-6 form-group"><label>Roll No.</label><input class="form-control" value="<?php echo htmlspecialchars($student["roll_no"], ENT_QUOTES, "UTF-8"); ?>" disabled></div>
                <div class="col-md-6 form-group"><label>Registration No.</label><input class="form-control" value="<?php echo htmlspecialchars($student["reg_no"], ENT_QUOTES, "UTF-8"); ?>" disabled></div>
            </div></div>
        </div></div>
    </div>
                    <div class="card mt-4">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Welder Certificate Information</h4>
                            <small class="text-muted">Form fields only. Saving is not connected.</small>
                        </div>
                        <div class="card-body">
                            <form autocomplete="off" onsubmit="return false;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group"><label for="welder_client">Client</label><input id="welder_client" class="form-control" name="welder_client"></div>
                                        <div class="form-group"><label for="welder_name">Welder Name</label><input id="welder_name" class="form-control" name="welder_name" value="<?php echo htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8'); ?>"></div>
                                        <div class="form-group"><label for="welder_dob">Date of Birth</label><input type="date" id="welder_dob" class="form-control" name="welder_dob" value="<?php echo htmlspecialchars($student['dob'], ENT_QUOTES, 'UTF-8'); ?>"></div>
                                        <div class="form-group"><label for="wps_reference">WPS Reference</label><input id="wps_reference" class="form-control" name="wps_reference"></div>
                                        <div class="form-group"><label for="base_metal">Base Metal</label><input id="base_metal" class="form-control" name="base_metal"></div>
                                        <div class="form-group"><label for="certificate_number">Certificate Number</label><input id="certificate_number" class="form-control" name="certificate_number"></div>
                                        <div class="form-group"><label for="certificate_test_date">Date of Test</label><input type="date" id="certificate_test_date" class="form-control" name="certificate_test_date"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group"><label for="welder_id_number">Welder ID No.</label><input id="welder_id_number" class="form-control" name="welder_id_number"></div>
                                        <div class="form-group"><label for="passport_number">Passport Number</label><input id="passport_number" class="form-control" name="passport_number"></div>
                                        <div class="form-group"><label for="test_coupon">Test Coupon</label><input id="test_coupon" class="form-control" name="test_coupon"></div>
                                        <div class="form-group"><label for="weld_length_thickness">Weld Length &amp; Thickness</label><input id="weld_length_thickness" class="form-control" name="weld_length_thickness"></div>
                                        <div class="form-group"><label for="welder_photo">Welder Photo</label><input type="file" accept="image/*" id="welder_photo" class="form-control" name="welder_photo"></div>
                                    </div>
                                </div>
                                <h5 class="mt-3 mb-3">Certificate Images</h5>
                                <div class="row">
                                    <div class="col-md-6 form-group"><label for="certificate_logo_1">Logo 1</label><input type="file" accept="image/*" id="certificate_logo_1" class="form-control" name="certificate_logo_1"></div>
                                    <div class="col-md-6 form-group"><label for="certificate_logo_2">Logo 2</label><input type="file" accept="image/*" id="certificate_logo_2" class="form-control" name="certificate_logo_2"></div>
                                    <div class="col-md-6 form-group"><label for="certificate_signature_1">Signature 1</label><input type="file" accept="image/*" id="certificate_signature_1" class="form-control" name="certificate_signature_1"></div>
                                    <div class="col-md-6 form-group"><label for="certificate_signature_2">Signature 2</label><input type="file" accept="image/*" id="certificate_signature_2" class="form-control" name="certificate_signature_2"></div>
                                    <div class="col-md-6 form-group"><label for="certificate_seal">Seal</label><input type="file" accept="image/*" id="certificate_seal" class="form-control" name="certificate_seal"></div>
                                </div>
                                <h5 class="mt-3 mb-3">Testing Variables and Qualification Limits</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-info"><tr><th>Welding Variable</th><th>Actual Values</th><th>Qualification Range</th></tr></thead>
                                        <tbody>
                                            <tr><th>Welding process</th><td>FCAW</td><td>FCAW</td></tr>
                                            <tr><th>Type used (manual, semi-auto)</th><td>Semi Auto</td><td>Semi Auto</td></tr>
                                            <tr><th>Backing (metal, weld metal, double welded, etc.)</th><td>Not Required</td><td>Not Applicable</td></tr>
                                            <tr><th>For Pipe / For Plate</th><td>Plate - 8&quot;</td><td>Plate - 8&quot;</td></tr>
                                            <tr><th>Base Metal Thickness</th><td>12.0 mm</td><td>12.0 mm</td></tr>
                                            <tr><th>Base metal P-or-S to P-or-S Number</th><td>P1 to P1</td><td>P1 to P1</td></tr>
                                            <tr><th>Filler Metal or electrode specification(s) (SFA)</th><td>A5.20</td><td>Spec No. with F No. 1-4</td></tr>
                                            <tr><th>Filler Metal or electrode classification(s)</th><td>E71T-1C</td><td>Class No. with F No. 1-4</td></tr>
                                            <tr><th>Filler metal F-Number</th><td>SF-71</td><td>SF-71</td></tr>
                                            <tr><th>Consumable insert (GTAW)</th><td>Not Applicable</td><td>Not Applicable</td></tr>
                                            <tr><th>Filler type (solid/metal or flux cored/powder) (GTAW)</th><td>Solid - 1.2mm</td><td>Solid - 1.2mm</td></tr>
                                            <tr><th>Deposit thickness for each process of welding pass</th><td>12.0 mm</td><td>Unlimited</td></tr>
                                            <tr><th>Process 1 (Root, Hot, Fill &amp; Cap): Three Layer Minimum</th><td>Not Applicable</td><td>Not Applicable</td></tr>
                                            <tr><th>Process 2 (SMAW) (Root, Hot, Fill &amp; Cap): Three Layer Minimum</th><td>12.0 mm</td><td>12.0 mm</td></tr>
                                            <tr><th>Position qualified</th><td>3G</td><td>3G</td></tr>
                                            <tr><th>Vertical progression (uphill or downhill)</th><td>Uphill</td><td>Uphill</td></tr>
                                            <tr><th>Type of fuel gas (OFW)</th><td>CO2 99.99%</td><td>CO2 99.99%</td></tr>
                                            <tr><th>Inert gas backing (GTAW, PAW, GMAW)</th><td>Not Required to Used</td><td>Not Used</td></tr>
                                            <tr><th>Transfer mode (spray/globular or pulse to short circuit - GMAW)</th><td>Not Applicable</td><td>Not Applicable</td></tr>
                                            <tr><th>FCAW, GMAW, GTAW, SMAW current type / polarity (AC, DCEP, DCEN)</th><td>DCEN</td><td>DCEN</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group"><label for="board_preparation">Switch of Board Preparation</label><textarea id="board_preparation" class="form-control" name="board_preparation" rows="3"></textarea></div>
                                    <div class="col-md-6 form-group"><label for="certificate_validity">Validity</label><input id="certificate_validity" class="form-control" name="certificate_validity" placeholder="e.g. 6 months"></div>
                                </div>
                                <h5 class="mt-3 mb-3">Results</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-light"><tr><th colspan="2">Non-Destructive Test</th><th colspan="2">Destructive Test</th></tr></thead>
                                        <tbody>
                                            <?php
                                            $welderTests = [
                                                ['Visual Inspection by CWI', 'Macro Exam'],
                                                ['Magnetic Particle Test', 'Root Bend'],
                                                ['Liquid Penetrant Test', 'Face Bend'],
                                                ['Radiography Test', 'Side Bend'],
                                                ['Ultrasonic Test', 'Fillet Weld Fracture']
                                            ];
                                            foreach ($welderTests as $testIndex => $testPair) {
                                                ?>
                                                <tr>
                                                    <th><?php echo htmlspecialchars($testPair[0], ENT_QUOTES, 'UTF-8'); ?></th>
                                                    <td><input class="form-control" name="welder_ndt_<?php echo $testIndex; ?>" aria-label="<?php echo htmlspecialchars($testPair[0], ENT_QUOTES, 'UTF-8'); ?> result"></td>
                                                    <th><?php echo htmlspecialchars($testPair[1], ENT_QUOTES, 'UTF-8'); ?></th>
                                                    <td><input class="form-control" name="welder_destructive_<?php echo $testIndex; ?>" aria-label="<?php echo htmlspecialchars($testPair[1], ENT_QUOTES, 'UTF-8'); ?> result"></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="form-group"><label for="certificate_statement">Certification Statement</label><textarea id="certificate_statement" class="form-control" name="certificate_statement" rows="3"></textarea></div>
                                <div class="row">
                                    <div class="col-md-6 form-group"><label for="welder_inspector">Welder / Inspector Name and Title</label><input id="welder_inspector" class="form-control" name="welder_inspector"></div>
                                    <div class="col-md-6 form-group"><label for="welder_authority">Approving Authority Name and Title</label><input id="welder_authority" class="form-control" name="welder_authority"></div>
                                </div>
                                <button type="reset" class="btn btn-light-secondary">Clear Form</button>
                            </form>
                        </div>
                    </div>

    <a class="btn btn-secondary mt-3" href="students.php?do=view&amp;view_id=<?php echo $studentId; ?>">Back to Student Profile</a>
</section>
<?php include "inc/footer.php"; ?>
