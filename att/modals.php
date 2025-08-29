
<div class="modal fade" id="addAttendanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="add_attendance.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Attendance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="date" class="form-control mb-2" name="date" id="add_date" required>
        <input type="text" class="form-control mb-2" name="user_name" placeholder="Username" required>
        
        <div class="row mb-2">
          <div class="col-md-6 mb-2 mb-md-0">
            <input type="number" step="0.01" class="form-control" name="deduction" placeholder="Deduction" required>
          </div>
          <div class="col-md-6">
            <select class="form-select" name="status" required>
              <option value="" disabled selected>Status</option>
              <option value="Late">Late</option>
              <option value="OB">OB</option>
              <option value="Absent">Absent</option>
              <option value="SL (Paid)">SL (Paid)</option>
              <option value="SL (Unpaid)">SL (Unpaid)</option>
              <option value="VL (Paid)">VL (Paid)</option>
              <option value="VL (Unpaid)">VL (Unpaid)</option>
              <option value="Maternity">Maternity</option>
              <option value="Paternity">Paternity</option>
              <option value="MagnaCarta">MagnaCarta</option>
            </select>
          </div>
        </div>

        <textarea class="form-control mb-2" name="remarks" placeholder="Remarks"></textarea>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Add Attendance</button>
      </div>
    </form>
  </div>
</div>
<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="edit_attendance.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Attendance</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" id="edit_date" class="form-control">
          </div>
          <input type="hidden" name="Employee_ID" id="edit_emp_id" class="form-control" readonly>
          <input type="hidden" name="recid" id="edit_attendance_id">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="user_name" id="edit_emp_name" class="form-control">
          </div>
          
          <div class="row mb-2">
           <div class="col-md-6 mb-2 mb-md-0">        
              <label>Deduction</label>
              <input type="number" name="deduction" id="edit_deduction" class="form-control">
            </div>
            <div class="col-md-6">
              <label>Status</label>
              <select class="form-select" name="status" id="edit_status" required>
              <option value="" disabled selected>Status</option>
              <option value="Late">Late</option>
              <option value="OB">OB</option>
              <option value="Absent">Absent</option>
              <option value="SL (Paid)">SL (Paid)</option>
              <option value="SL (Unpaid)">SL (Unpaid)</option>
              <option value="VL (Paid)">VL (Paid)</option>
              <option value="VL (Unpaid)">VL (Unpaid)</option>
              <option value="Maternity">Maternity</option>
              <option value="Paternity">Paternity</option>
              <option value="MagnaCarta">MagnaCarta</option>
              </select>

            </div>

            <div class="mb-3">
            <label>Remarks</label>
            <input type="text" name="remarks" id="edit_remarks" class="form-control">
          </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script type="text/javascript">
function openEditModal(attendance) {
  document.getElementById('edit_date').value = attendance.date;
  document.getElementById('edit_emp_id').value = attendance.employee_id;
  document.getElementById('edit_attendance_id').value = attendance.recid;
  document.getElementById('edit_emp_name').value = attendance.user_name;
  document.getElementById('edit_deduction').value = attendance.deduction;
  document.getElementById('edit_status').value = attendance.status;
  document.getElementById('edit_remarks').value = attendance.remarks;
  document.getElementById('edit_status').value = attendance.status;
}

</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const addAttendanceModal = document.getElementById('addAttendanceModal');
  const addDateInput = document.getElementById('add_date');

  addAttendanceModal.addEventListener('show.bs.modal', function () {
    const today = new Date().toISOString().split('T')[0]; // Format: YYYY-MM-DD
    addDateInput.value = today;
  });
});
</script>