$( document ).ready(function() {
    $(document).on('click','.prosesCekIDBayar',function(e)
    { 
            /* simpan ke database */
            var nik =  $("#nik").val();
            var id_periode = $("#jalur_penerimaan").val();
            prosesCekIDBayar(nik,id_periode);
    });
    $(document).on('click','.prosesCekSudahBayar',function(e)
    { 
            /* simpan ke database */
            var id_bayar =  $("#id_bayar").val();
            prosesCekSudahBayar(id_bayar);
    });
})
function prosesCekIDBayar(nik,id_periode)
{
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "/preregistrasi/prosesCekIDBayar",
            data: {
                nik:nik,
                id_periode:id_periode
            },
            type: "POST",
            dataType : "json",
            cache: false,
            beforeSend: function() {
            //  $('#spinner-modal').modal('show') ;
            },
            success: function(databack) {
            // $('#spinner-modal').modal('hide');
            
            if(databack.err=='s') {
                    window.location.href = "/preregistrasi/previewcetak/"+databack.param;;
            } else {
                Swal.fire(databack.err);
            }    
            }
        });

}
function prosesCekSudahBayar(id_bayar)
{
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "/preregistrasi/prosesCekSudahBayar",
            data: {
                id_bayar:id_bayar
            },
            type: "POST",
            dataType : "json",
            cache: false,
            beforeSend: function() {
            //  $('#spinner-modal').modal('show') ;
            },
            success: function(databack) {
            // $('#spinner-modal').modal('hide');
            
            if(databack.err=='s') {
                Swal.fire("ID BAYAR ANDA SUDAH BERHASIL PEMBAYARAN DI BANK");
            } else {
                Swal.fire(databack.err);
            }    
            }
        });

}