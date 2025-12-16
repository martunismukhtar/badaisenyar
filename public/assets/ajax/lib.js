function IsEmail(email) {
    var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    return regex.test(email);
  }
  function isDesimal(evt) {
          evt = (evt) ? evt : window.event
          var charCode = (evt.which) ? evt.which : evt.keyCode
          if (charCode == 46) //decimal
          return true
          else if (charCode > 31 && (charCode < 48 || charCode > 57)) {
              //status = "This field accepts numbers only."
              alert("Data harus format desimal, contoh = 3.19");
              return false
          }
          //status = ""
          return true
      }
  function checkIt(evt) {
          evt = (evt) ? evt : window.event
          var charCode = (evt.which) ? evt.which : evt.keyCode
          if (charCode > 31 && (charCode < 48 || charCode > 57)) {
              //status = "This field accepts numbers only."
              alert("Data harus bertipe angka (0..9)");
              return false
          }
          //status = ""
          return true
      }
  function huruf(evt) {
          evt = (evt) ? evt : window.event
          var charCode = (evt.which) ? evt.which : evt.keyCode
          if ((charCode > 64 && charCode < 91) || (charCode > 96 && charCode < 123)) {
              //status = "This field accepts numbers only."
              alert("Data harus bertipe huruf (a..z)");
              return false
          }
          //status = ""
          return true
      }    