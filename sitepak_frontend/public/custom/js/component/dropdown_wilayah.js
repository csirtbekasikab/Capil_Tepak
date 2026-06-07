class DropdownWilayah extends BaseComponent{
    constructor(){
        super();
        let componentObject=this;
        cash(function(){
            cash("body").on("change","[data-component='"+componentObject.objectName+"']",async function(){
                let map=cash(this).data("map");
                let existLembaga=Object.values(map).includes("lembaga");
                if(cash(this).val()!=0 || existLembaga){
                    let param=cash(this).data("param");
                    let formData=new FormData();
                    Object.entries(param).forEach((entry)=>{
                        let [key,value]=entry;
                        formData.append(key,cash("#"+value).val());
                    });
                    let htmlObject=this; 
                    let methodForm="POST";
                    let actionForm=cash(this).data("url");
                    let result;
                    cash("option:not([value='"+cash(this).val()+"'])",this).attr("disabled","disabled");
                    try{
                        result =await axios({ 
                            method: methodForm,
                            url: actionForm,
                            data: formData
                        });                        
                    }catch(err){
                        componentObject.onError(htmlObject,err.response.data);
                    }
                    componentObject.onSuccess(htmlObject,result.data);
                }else{
                    Object.keys(map).forEach(idTag=>{
                        let jsonDefault=cash("#"+idTag).data("default");
                        if(jsonDefault){
                            cash("#"+idTag).html("");
                            Object.entries(jsonDefault).forEach(entry => {
                                let [key,value]=entry;
                                let option=cash("<option></option>").attr("value",key).html(value);
                                cash("#"+idTag).append(option);
                            });
                            if(cash("#"+idTag).data("component")==componentObject.objectName){
                                cash("#"+idTag).trigger("change");
                            }
                        }                        
                    });
                }
            });
        });
    }
    onSuccess(htmlObject,response){
        super.onSuccess(htmlObject,response);
        cash("option:not([value='"+cash(htmlObject).val()+"'])",htmlObject).removeAttr("disabled");
    }
    onError(objectHtml,response){ 
        super.onError(objectHtml,response);
        cash("option:not([value='"+cash(htmlObject).val()+"'])",htmlObject).removeAttr("disabled");
    }
}
let dropdownWilayah=new DropdownWilayah();