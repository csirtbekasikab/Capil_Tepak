class App{
    constructor(){
        let objectApp=this;
        cash(function(){
            cash("#confirm-ok").on("click",async function(){
                objectApp.okConfirm();
            });
            cash("#confirm-cancel").on("click",function(){                
                objectApp.cancelConfirm();
            });
            cash("#modal-warning").modal("on.show",function(){
                setTimeout(function(){
                    document.getElementById("warning-ok").focus();
                },1000);
                
            });
            cash("#modal-confirm").modal("on.show",function(){
                setTimeout(function(){
                    document.getElementById("confirm-ok").focus();
                },1000);
                
            });
            axios.defaults.headers.common['X-Requested-With'] = 'axios';
            axios.defaults.withCredentials = true;
            Pristine.addValidator("equals", function(value, param1) {
                return cash(param1).val() == value;
            }, "Tidak sama", 5, false);
            Pristine.addValidator("notzero", function(value) {
                return value != "0";
            }, "Tidak nol", 5, false);
            Pristine.addValidator("formattanggal", function(value) {
                let check = false;
				let re = /^\d{1,2}-\d{1,2}-\d{4}$/;
				if(re.test(value)){
					let adata = value.split('-');
					let gg = parseInt(adata[0],10);
					let mm = parseInt(adata[1],10);
					let aaaa = parseInt(adata[2],10);
					let xdata = new Date(aaaa,mm-1,gg);
					if( (xdata.getFullYear() === aaaa) && (xdata.getMonth() === mm - 1) && (xdata.getDate() === gg) ){
						check = true;
					}else{
						check = false;
					}
				}else{
					check = false;
				}
				return check;
            }, "Format tanggal tidak valid", 4, false);
            Pristine.addValidator("tanggalmax",function(value,param1){
                let cek = false;
				let bday = new Date();
				let tday = new Date();
				let birth = value.split('-');				
				let sekarang=param1.split('-');
				bday.setFullYear(parseInt(birth[2],10),parseInt(birth[1],10)-1,parseInt(birth[0],10));
				tday.setFullYear(parseInt(sekarang[2],10),parseInt(sekarang[1],10)-1,parseInt(sekarang[0],10));

				if(bday <= tday){
					cek = true;
				}
				return cek;
            },"Tanggal melebihi tanggal ${1}", 5, false);
            Pristine.addValidator("tanggalmin",function(value,param1){
                let cek = false;
				let bday = new Date();
				let tday = new Date();
				let birth = value.split('-');				
				let sekarang=param1.split('-');
				bday.setFullYear(parseInt(birth[2],10),parseInt(birth[1],10)-1,parseInt(birth[0],10));
				tday.setFullYear(parseInt(sekarang[2],10),parseInt(sekarang[1],10)-1,parseInt(sekarang[0],10));

				if(bday >= tday){
					cek = true;
				}
				return cek;
            },"Tanggal kurang dari tanggal ${1}", 5, false);
            Pristine.addValidator("formatbulan", function(value) {
                let check = false;
				let re = /^\d{1,2}-\d{4}$/;
				if(re.test(value)){
					let adata = value.split('-');
					let gg = 1
					let mm = parseInt(adata[0],10);
					let aaaa = parseInt(adata[1],10);
					let xdata = new Date(aaaa,mm-1,gg);
					if( (xdata.getFullYear() === aaaa) && (xdata.getMonth() === mm - 1) && (xdata.getDate() === gg) ){
						check = true;
					}else{
						check = false;
					}
				}else{
					check = false;
				}
				return check;
            }, "Format bulan tidak valid", 4, false);
            Pristine.addValidator("bulanmax",function(value,param1){
                let cek = false;
				let bday = new Date();
				let tday = new Date();
				let birth = value.split('-');				
				let sekarang=param1.split('-');
				bday.setFullYear(parseInt(birth[1],10),parseInt(birth[0],10)-1,1);
				tday.setFullYear(parseInt(sekarang[1],10),parseInt(sekarang[0],10)-1,1);
				if(bday <= tday){
					cek = true;
				}
				return cek;
            },"Bulan melebihi tanggal ${1}", 5, false);
            Pristine.addValidator("bulanmin",function(value,param1){
                let cek = false;
				let bday = new Date();
				let tday = new Date();
				let birth = value.split('-');				
				let sekarang=param1.split('-');
				bday.setFullYear(parseInt(birth[1],10),parseInt(birth[0],10)-1,1);
				tday.setFullYear(parseInt(sekarang[1],10),parseInt(sekarang[0],10)-1,1);
				if(bday >= tday){
					cek = true;
				}
				return cek;
            },"Bulan kurang dari tanggal ${1}", 5, false);
            Pristine.addValidator("minto",function(value,param1){
                let cek = false;
				let intValue2=parseInt(cash(param1).val());
                let intValue1=parseInt(value);
                if(intValue2>intValue1){
                    cek=true;
                }
				return cek;
            },"Nilai lebih dari ${1}", 5, false);
            if(typeof Inputmask!="undefined"){
                Inputmask.extendAliases({
                    "nama":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "1{+}",
                        definitions: {
                            "1": {
                                validator: "[a-zA-Z\', .\-]"
                            }                        
                        }
                    },
                    "alamat":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "2{+}",
                        definitions: {
                            "2": {
                                validator: "[a-zA-Z0-9\', .\/\(\)\-]"
                            }                        
                        }
                    },
                    "nama-cari":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "3{+}",
                        definitions: {
                            "3": {
                                validator: "[a-zA-Z\', %.\-]"
                            }                        
                        }
                    },
                    "alamat-cari":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "4{+}",
                        definitions: {
                            "4": {
                                validator: "[a-zA-Z0-9\', %.\/\(\)\-]"
                            }                        
                        }
                    },
                    "user":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "5{+}",
                        definitions: {
                            "5": {
                                validator: "[0-9A-Za-z_\u0410-\u044F\u0401\u0451\u00C0-\u00FF\u00B5]"
                            }                        
                        }
                    },
                    "ip_address":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "6{+}",
                        definitions: {
                            "6": {
                                validator: "[0-9\;,./]"
                            }                        
                        }
                    },
                    "nama_dashboard":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "7{+}",
                        definitions: {
                            "7": {
                                 validator: "[a-zA-Z0-9 -]"
                            }                        
                        }
                    },
                    "id_dwh":{
                        greedy:false,
                        autoUnmask: true,
                        mask: "8{+}",
                        definitions: {
                            "8": {
                                 validator: "[a-zA-Z0-9_]"
                            }                        
                        }
                    }
                }); 
            }                        
        });        
    }
    showConfirm(idTag,message){
        cash("#confirm-text").html(message);        
        cash("#modal-confirm").data("object",idTag);
        cash("#modal-confirm").modal("show");        
    }
    async okConfirm(){
        let objectHtml=cash("#modal-confirm").data("object");
        let component =eval("("+cash("#"+objectHtml).data("component")+")");
        cash("#modal-confirm").modal("hide");
        component.onConfirm(cash("#"+objectHtml).get(0));
    }
    cancelConfirm(){
        let objectHtml=cash("#modal-confirm").data("object");
        let component =eval("("+cash("#"+objectHtml).data("component")+")");
        component.onCancel(cash("#"+objectHtml).get(0));
    }
    showSuccess(message){
        cash("#success-text").html(message);
        Toastify({
            node: cash("#success-notification")
                .clone()
                .removeClass("hidden")[0],
            duration: 3000,
            newWindow: true,
            close: true,
            gravity: "top",
            position: "center",
            stopOnFocus: true,
        }).showToast();
    }
    showWarning(message){
        cash("#warning-text").html(message);
        cash("#modal-warning").modal("show");
    }
    showLoading(idTag){
        if(typeof idTag =="undefined"){
            idTag="loading";
        }
        cash("#"+idTag).removeClass("hidden");
    }
    hideLoading(idTag){
        if(typeof idTag=="undefined"){
            idTag="loading";
        }
        cash("#"+idTag).addClass("hidden");
    }
    showInLineWarning(target,message){
        cash("#inline-warning .inlinetext").html(message);
        let html=cash("#inline-warning").html();
        cash("#"+target).html(html);
    }
    onAjax(idTag){
        cash(function () {
            if(typeof Inputmask!="undefined"){
                cash("#"+idTag+" [data-inputmask], #"+idTag+" [data-inputmask-mask], #"+idTag+" [data-inputmask-alias], #"+idTag+" [data-inputmask-regex]").each(function(index,element){
                    if(typeof element.inputmask == "undefined"){
                        Inputmask().mask(element);
                    }
                });
            }
            if(typeof formCari!="undefined"){
                formCari.onAjax(idTag);
            }
            if(typeof formInput!="undefined"){
                formInput.onAjax(idTag);
            }
            if(typeof formPaging!="undefined"){
                formPaging.onAjax(idTag);
            }            
            if(typeof fieldTail!="undefined"){                
                fieldTail.onAjax(idTag);
            }
            if(typeof inputPassword!="undefined"){
                inputPassword.onAjax(idTag);
            }            
            feather.replace({
                "stroke-width": 1.5,
            });
            cash("#"+idTag+" script[type='text/javascript']").each(function(){
                eval(cash(this).html());
            });
            cash("#"+idTag+" .tooltip").each(function () {
                let options = {
                    content: cash(this).attr("title"),
                };
        
                if (cash(this).data("trigger") != undefined) {
                    options.trigger = cash(this).data("trigger");
                }
        
                if (cash(this).data("placement") != undefined) {
                    options.placement = cash(this).data("placement");
                }
        
                if (cash(this).data("theme") != undefined) {
                    options.theme = cash(this).data("theme");
                }
        
                if (cash(this).data("tooltip-content") != undefined) {
                    options.content = cash(cash(this).data("tooltip-content"))[0];
                }
        
                cash(this).removeAttr("title");
        
                tippy(this, {
                    arrow: roundArrow,
                    animation: "shift-away",
                    ...options,
                });
            });            
        });
    }    
}
var app=new App();