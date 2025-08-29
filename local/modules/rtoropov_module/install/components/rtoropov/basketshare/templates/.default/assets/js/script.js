document.addEventListener('DOMContentLoaded', function() {

       let basketsharePopupWrapper = document.querySelector('.basketshare_popup_wrapper');
       let basketshareButtonOpen = document.querySelector('.basketshare_button_open');
       let basketsharePopupClose = document.querySelector('.basketshare_popup_close');
       let basketsharePopupCopy = document.querySelector('.basketshare_popup_copy');

       
       basketshareButtonOpen.addEventListener('click', (e) => {
              e.preventDefault();
              basketsharePopupWrapper.classList.add('active');

              let inputElement = document.querySelector('.basketshare_input');

              BX.ajax.runComponentAction("rtoropov:basketshare", "getLink", {
                     mode: 'class',
                     data: {}
               })
               .then(function(response) {
                     inputElement.value = response.data.link;
               })
               .catch(function(error) {
                     console.error(error);
               });
       });

       basketsharePopupCopy.addEventListener('click', (e) => {
              e.preventDefault();
               
              let inputElement = document.querySelector('.basketshare_input');

              inputElement.select();

              document.execCommand('copy');
       });

       basketsharePopupClose.addEventListener('click',(e) => {
              e.preventDefault();
              basketsharePopupWrapper.classList.remove('active');
       });

       document.addEventListener('click', (e) => {
           if(e.target === basketsharePopupWrapper) {
               basketsharePopupWrapper.classList.remove('active');
           }
       });

});