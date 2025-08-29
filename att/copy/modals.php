<?php
$emp_sql = "SELECT Employee_ID, Full_name FROM employees ORDER BY Full_name";
$emp_res = $conn->query($emp_sql);
$emp_options = '';
while ($emp = $emp_res->fetch_assoc()) {
  $emp_options .= '<option value="' . $emp['Full_name'] . '" data-id="' . $emp['Employee_ID'] . '">' . $emp['Full_name'] . '</option>';
}
?>

<!-- Add Modal -->
<div class="modal fade" id="addAttendanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="add_attendance.php" method="POST" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Attendance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <select class="form-select mb-2" name="Full_name" id="emp_name" required>
          <option value="">Select Employee</option><?= $emp_options ?>
        </select>
        <input type="text" class="form-control mb-2" name="Employee_ID" id="emp_id" readonly required placeholder="Employee ID">
        <input type="date" class="form-control mb-2" name="date" required>
        <input type="number" step="0.01" class="form-control mb-2" name="deduction" required placeholder="Deduction">
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="edit_attendance.php" method="POST" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Edit Attendance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="attendance_id" id="edit_attendance_id">
        <select class="form-select mb-2" name="Full_name" id="edit_emp_name" required>
          <option value="">Select Employee</option><?= $emp_options ?>
        </select>
        <input type="text" class="form-control mb-2" name="Employee_ID" id="edit_emp_id" readonly required placeholder="Employee ID">
        <input type="date" class="form-control mb-2" name="date" id="edit_date" required>
        <input type="number" step="0.01" class="form-control mb-2" name="deduction" id="edit_deduction" required placeholder="Deduction">
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
    </form>
  </div>
</div>
