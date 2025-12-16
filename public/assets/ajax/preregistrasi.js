$( document ).ready(function() {
    
    /* jika NIK di ubah, maka harus reset ulang */ 
    $(document).on('keyup','#nik',function(ee){
        var id_jalur_penerimaan = $(this).find(':selected').attr("data-idjalur");
             reset_nik();
    })
    $(document).on('click','.prosesdaftar',function(e)
    { 
            /* simpan ke database */
            var fakultas = $("#prodi_a").find(':selected').attr('data-kdfakultas');
            var jenjang = $("#prodi_a").find(':selected').attr('data-jenjang');
            var prodi = $("#prodi_a").find(':selected').attr('data-namaprodi');
            var kd_fjjp7 = $("#prodi_a").find(':selected').attr('data-kdfjjp7');
            var semester = $("#jalur_penerimaan").find(':selected').attr('data-semester');
           // alert(semester);
    
         daftar(fakultas,jenjang,prodi,kd_fjjp7,semester);
    });

    // $(document).on('change','#jalur_penerimaan',function(ee){
    //     var param = $(this).val();
    //     var return_id = "#fakultas";
    //     var url = "getFakultasBuka";
    //     var controller = "/referensi/";
    //     getData_return_html(param,return_id,url,controller);
    // });

    $(document).on('change','#jalur_penerimaan',function(ee){
        var jalur_penerimaan = $('#jalur_penerimaan').val();
        var id_jalur_penerimaan = $(this).find(':selected').attr("data-idjalur");
        var fakultas = "";
        var  return_id = [];

        const_param = {
            id_periode:jalur_penerimaan,
            fakultas:fakultas
            };

            $('#prodi_a').empty().append('<option selected="selected" value="">Prodi Pilihan 1</option>')
            $('#prodi_b').empty().append('<option selected="selected" value="">Prodi Pilihan 2</option>')
    
            if(id_jalur_penerimaan=="9")
            {
                  return_id = ['#prodi_a','#prodi_b'];
                  $("#datepicker").attr("min", "2002-01-01");
                  $('#nisn').attr('type', 'text');
                  $('#nisn').val("");
            }
            else
            {
                  return_id = ['#prodi_a'];
                  $("#datepicker").attr("min", "1960-01-01");
                  $('#nisn').attr('type', 'hidden');
                  $('#nisn').val('1234567890');
            }
        
        var url = "getProdiBuka";
        var controller = "/referensi/";
        getData_return_html_multi(const_param,return_id,url,controller);
    })
    
    $(document).on('change','#propinsi_siswa',function(ee){
        var propinsi = $(this).val();
        get_kabupaten(propinsi);
       // alert("tes");
    });
    $(document).on('change','#propinsi_lahir',function(ee){
        var propinsi = $(this).val();
        get_kabupaten_lahir(propinsi);
    });

    $("#file").change(function () {
        var fileExtension = ['jpeg', 'jpg'];
        if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
            Swal.fire("Format berikut yang diizinkan : "+fileExtension.join(', '));
            $(this).val("");
            return false;
        }
        else if($.size<="300")
        {
            Swal.fire("Maksimum ukuran file yang diizinkan : 300 KB");
            $(this).val("");
            return false;
        }
        else
        {
            return true;
        }
    });
      
});
function reset_nik()
{
    $("#konfirmasi_nik").val("");
    $("#nama_siswa").val("");
    $("#alamat_siswa").val("");
    $('#propinsi_siswa').prop('selectedIndex',0);
    $('#kabkota_siswa').prop('selectedIndex',0);
    $("#kodepos").val("");
    $("#telp_siswa").val("");
    $("#email").val("");
    $('#propinsi_lahir').prop('selectedIndex',0);
    $('#kabkota_lahir').prop('selectedIndex',0);
    $("#datepicker").val("");
    $('#jenis_kelamin').prop('selectedIndex',0);
}
function getData_return_html(param,return_id,url,controller)
{
    $.ajax({
               url: controller+url,
               headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
               data: 
                       {
                           param:param
                       },
               type: "POST",
               dataType : "html",
               beforeSend: function() {
                 $(return_id).html('loading...') ;
               },
               success: function(databack) {
                  $(return_id).html(databack);
              }
          });
}
function getData_return_html_multi(const_param,return_id,url,controller)
{
  //  alert(return_id);
    $.ajax({
        url: controller+url,
        headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       },
        data: const_param,
        type: "POST",
        dataType : "html",
        success: function(databack) {
          if(return_id.length>0)
          {
            for (let i = 0; i < return_id.length; i++) {
                $(return_id[i]).html(databack);
            }
           
          }
       }
   });
}
function daftar(fakultas,jenjang,prodi,kd_fjjp7,semester)
{
  
       // e.preventDefault();
     
        var formData = new FormData();
        var frm = $('.flogin');
        var formData = new FormData(frm[0]);
        formData.append('fakultas', fakultas);
        formData.append('jenjang', jenjang);
        formData.append('prodi', prodi);
        formData.append('kd_fjjp7', kd_fjjp7);
        formData.append('semester', semester);
   
        $.ajax({
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "/preregistrasi/prosesDaftar",
        data: formData,
        contentType: false,
        processData: false,
        type: "POST",
        dataType : "json",
        cache: false,
        beforeSend: function() {
        //  $('#spinner-modal').modal('show') ;
        },
        success: function(databack) {
            // $('#spinner-modal').modal('hide');
            
            if(databack.err=='s') {
                Swal.fire("Sukses Pendaftaran Pembelian PIN");
                //alert("masuk");
                window.location.href = "/preregistrasi/previewcetak/"+databack.param;
                // window.location.href = BASE_URL+"index.php/daftar/cetak";
                //  alert(databack.err);
            } else {
                //alert(databack.err);
                $(databack.klas).focus();
                Swal.fire(databack.err);
                
            }    
        }
        });
    
}
function tesUpload(e)
{
        e.preventDefault();

        var formData = new FormData();
        var frm = $('.flogin');
        var formData = new FormData(frm[0]);
        $.ajax({
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "/preregistrasi/tesUpload",
        data: formData,
        contentType: false,
        processData: false,
        type: "POST",
        dataType : "json",
        cache: false,
        beforeSend: function() {
        //  $('#spinner-modal').modal('show') ;
        },
        success: function(databack) {
            // $('#spinner-modal').modal('hide');
            
            if(databack.err=='s') {
                Swal.fire("Sukses Pendaftaran Pembelian PIN");
                //alert("masuk");
                // window.location.href = BASE_URL+"index.php/daftar";
                // window.location.href = BASE_URL+"index.php/daftar/cetak";
                //  alert(databack.err);
            } else {
                //alert(databack.err);
                $(databack.klas).focus();
                Swal.fire(databack.err);
                
            }    
        }
        });

}
function get_kabupaten(kode_propinsi)
{
    $.ajax({
               url: "/preregistrasi/getKabupaten",
               headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
               data: 
                       {
                           kode_propinsi:kode_propinsi
                       },
               type: "POST",
               dataType : "html",
               beforeSend: function() {
                 $('#kabkota_siswa').html('loading...') ;
               },
               success: function(databack) {
                  $('#kabkota_siswa').html(databack);
              }
          });
}

function get_kabupaten_lahir(kode_propinsi)
{
    $.ajax({
               url: "/preregistrasi/getKabupatenLahir",
               headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
               data: 
                       {
                           kode_propinsi:kode_propinsi
                       },
               type: "POST",
               dataType : "html",
               beforeSend: function() {
                 $('#kabkota_lahir').html('loading...') ;
               },
               success: function(databack) {
                  $('#kabkota_lahir').html(databack);
              }
          });
}
