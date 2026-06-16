$(document).ready(function () {

    
    $('#password').on('input', function () {
        let value = this.value;
        let regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;
        if (!regex.test(value)) {
            this.setCustomValidity("Password must contain uppercase, lowercase, number and special character");
        } else {
            this.setCustomValidity("");
        }
    });

    
    $(document).on('click', '.edit-btn', function () {
        $('#update_id').val($(this).attr('data-id'));
        $('#update_name').val($(this).attr('data-name'));
        $('#update_email').val($(this).attr('data-email'));
        $('#update_department').val($(this).attr('data-department'));
        $('#update_salary').val($(this).attr('data-salary'));
    });

    
    function refreshDashboardData() {
        $.get('dashboard.php', function (htmlHtml) {
            let freshDom = $(htmlHtml);
            
            
            $('#employee-table-body').html(freshDom.find('#employee-table-body').html());
            $('#stat-total-workers').html(freshDom.find('#stat-total-workers').html());
            $('#stat-monthly-outflow').html(freshDom.find('#stat-monthly-outflow').html());
        });
    }

    
    $('#addEmployeeForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: 'addemployee.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (data) {
                if (data.success) {
                    $('#addEmployeeForm')[0].reset();
                    $('#addEmployee').modal('hide');
                    refreshDashboardData();
                } else {
                    alert("Error creating record: " + data.error);
                }
            },
            error: function () {
                alert("Failed to process server parsing data. Check response formatting.");
            }
        });
    });

    
    $('#editEmployeeForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: 'updateemployee.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (data) {
                if (data.success) {
                    $('#editEmployee').modal('hide');
                    refreshDashboardData();
                } else {
                    alert("Error updating record: " + data.error);
                }
            },
            error: function () {
                alert("Failed to process server records update. Check JSON structure.");
            }
        });
    });

    
    $(document).on('click', '.delete-btn', function (e) {
        e.preventDefault();
        if (confirm("Are you sure you want to delete this employee?")) {
            let id = $(this).attr('data-id');

            $.ajax({
                url: 'deleteemployee.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function (data) {
                    if (data.success) {
                        refreshDashboardData();
                    } else {
                        alert("Error deleting record: " + data.error);
                    }
                },
                error: function () {
                    alert("An error occurred during tracking removal transmission.");
                }
            });
        }
    });

});