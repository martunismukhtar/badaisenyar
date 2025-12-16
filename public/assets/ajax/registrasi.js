$( document ).ready(function() {
        $(document).on('change','#propinsi_siswa',function(ee){
            var propinsi = $(this).val();
            var return_id = '#kabkota_siswa';
            get_kabupaten(propinsi,return_id);
        // alert("tes");
        });
        $(document).on('change','#propinsi_lahir',function(ee){
            var propinsi = $(this).val();
            var return_id = '#kabkota_lahir';
            get_kabupaten(propinsi,return_id);
        // alert("tes");
        });
        $(document).on('change','#panlok_ujian',function(ee){
            var param = $(this).val();
            var return_id = "#lokasi_ujian";
            var url = "getLokasi";
            var controller = "/referensi/";
            getData_return_html(param,return_id,url,controller);
        });
})
function getData_return_html(param,return_id,url,controller)
{
    $.ajax({
               url: controller+url,
               headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
               data: 
                       {
                           ptn:param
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
function get_kabupaten(kode_propinsi,return_id)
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
                 $(return_id).html('loading...') ;
               },
               success: function(databack) {
                  $(return_id).html(databack);
              }
          });
}