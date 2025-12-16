$( document ).ready(function() {
    
    $(document).on('click','.proseslogin',function(e){
        e.preventDefault();
        $.ajax({
           headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
           url: "/login/proseslogin",
           data: $('.flogin').serialize(),
           type: "POST",
           dataType : "json",
           cache: false,
           beforeSend: function() {
           //  $('#spinner-modal').modal('show') ;
           },
           success: function(databack) {
             // $('#spinner-modal').modal('hide');
             
              if(databack.err=='s') {
                  //alert("masuk");
                  // window.location.href = BASE_URL+"index.php/daftar";
                  // window.location.href = BASE_URL+"index.php/daftar/cetak";
                  Swal.fire("Terimakasih anda berhasi login");
                    window.location.href = "/registrasi";
              } else {
                Swal.fire(databack.err);
              }    
           }
        });
    });

});
