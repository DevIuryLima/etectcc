function acesso(){

                var data = new Date();
                var dias = data.GetDay();
                var mes  = data.getMonth();
                var ano  = data.getYear();
                var hoje = data.getDate();
                var hora = data.getHours();
                var min  = data.getMinutes();
                var sec  = data.getSeconds();
                var strHora = hora + ":" + min + ":" + sec;
                var strData = hoje + " de " + mes + " de " + ano + ", " + strHora;
                document.write(strData);

}