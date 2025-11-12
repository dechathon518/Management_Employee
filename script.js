$(document).ready(function() {

    moment.locale('th');

    var table = $('#employees').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "server_processing.php",
            "type": "POST",
            "data": { "action": "read" }
        },
        "language": {
            url: '//cdn.datatables.net/plug-ins/2.0.8/i18n/th.json',
        },
        "columnDefs": [{
            "targets": [6], // your case first column
            "className": "text-center",
            "width": "150px"
        },{
            "targets": [1,5], // The column index to format
            "render": function(data, type, row, meta) {
                // Convert the date to Thai Buddhist calendar format
                var date = moment(data, 'YYYY-MM-DD');
                var buddhistYear = date.year() + 543;
                date.year(buddhistYear);
                return date.format('DD-MMM-YYYY');
            }
        }],
        "columns": [
            { "data": "emp_no" },
            { "data": "birth_date" },
            { "data": "first_name" },
            { "data": "last_name" },
            { "data": "gender" },
            { "data": "hire_date" },
            {
                "data": null,
                "className": "text-center",
                "defaultContent": '<button class="btn btn-sm btn-warning editButton"><i class="fa-solid fa-pen-to-square"></i> แก้ไข</button> <button class="btn btn-sm btn-danger deleteButton"><i class="fa-solid fa-trash-can"></i> ลบ</button>'
            }
        ]
    });

    $('.date_picker').datepicker({
        format: 'yyyy-mm-dd',
        language: 'th',
        todayBtn: 'linked',
        todayHighlight: true,
        autoclose: true
    });

    // $('.hire_date').datepicker({
    //     format: 'yyyy-mm-dd',
    //     language: 'th',
    //     todayBtn: 'linked',
    //     todayHighlight: true,
    //     autoclose: true
    // });

    $('#createButton').on('click', function() {
        $('#employeesForm')[0].reset();
        // $('#emp_no').val('');
        $('#action').val('create');
        $('#emp_no').prop("readonly",false);
        $('#employeesModal').modal('show');
    });

    $('#employees tbody').on('click', '.editButton', function() {
        var data = table.row($(this).parents('tr')).data();
        $('#action').val('update');
        $('#emp_no').val(data.emp_no);
        $('#emp_no').prop("readonly",true);
        $('#birth_date').val(data.birth_date);
        $('#first_name').val(data.first_name);
        $('#last_name').val(data.last_name);
        // $('#gender').val(data.gender);
        // $("[name=gender]").val(data.gender);
        // document.querySelector('input[name=gender][value='+data.gender+']').checked = true;
        $("input[name=gender][value=" + data.gender + "]").attr('checked', 'checked');
        $('#hire_date').val(data.hire_date);          
        $('#employeesModal').modal('show');
    });

    $('#employees tbody').on('click', '.deleteButton', function() {
        var data = table.row($(this).parents('tr')).data();
        Swal.fire({
            title: "Are you sure?",
            text: "คุณต้องการที่จะลบข้อมูล ใช่หรือไม่!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
          }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'server_processing.php',
                    type: 'POST',
                    data: { action: 'delete', emp_no: data.emp_no },
                    success: function(response) {
                        table.ajax.reload();
                        Swal.fire({
                            title: "Good job!",
                            text: "ลบข้อมูลเรียบร้อย!",
                            icon: "success"
                        });
                    }
                });
            }
        });
    });


    $('#employeesForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        // formData.append('action', $('#userId').val() ? 'update' : 'create');
        $.ajax({
            url: 'server_processing.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            // enctype: 'multipart/form-data',
            success: function(response) {
                $('#employeesModal').modal('hide');
                table.ajax.reload();
                Swal.fire({
                    title: "Good job!",
                    text: "บันทึกข้อมูลเรียบร้อย!",
                    icon: "success"
                });
            }
        });
    });
});