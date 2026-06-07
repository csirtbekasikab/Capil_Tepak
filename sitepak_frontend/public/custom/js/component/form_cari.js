class FormCari extends BaseComponent{
    constructor(){
        super();
        let componentObject=this;
    }
    async onSubmit(objectHtml){
        let formData=new FormData(objectHtml);
        let params={};
        let headers={};
        formData.forEach(function(value, key){
            params[key] = value;
        });
        if(cash(objectHtml).data("loading")){
            headers={"X-Requested-With":"XMLHttpRequest"};
        }                
        let methodForm=cash(objectHtml).attr("method");
        let actionForm=cash(objectHtml).attr("action");
        let result;
        try {
            if(methodForm=="get"){
                result =await axios({ 
                    method: methodForm,
                    url: actionForm,
                    params: params,
                    headers:headers
                });
            }else{
                result =await axios({ 
                    method: methodForm,
                    url: actionForm,
                    data: formData,
                    headers:headers
                });
            }            
        } catch (err) {                    
            this.onError(objectHtml,err.response.data);
            return;
        }
        this.onSuccess(objectHtml,result.data); 
    }
    onSuccess(objectHtml,response){
        cash("[type='submit']",objectHtml).removeAttr("disabled","disabled");  
        super.onSuccess(objectHtml,response);  
    }
    onAjax(idTag){
        let componentObject=this;
        cash("#"+idTag+" form[data-component='"+this.objectName+"']").each(function(){
            let pristine = new Pristine(this,{
                classTo: "form-inline",
                errorClass: "has-error",
                errorTextParent:"tidak-ada"
            });                                      
            cash(this).on("submit",function(e){
                e.preventDefault();
                cash("[type='submit']",this).attr("disabled","disabled");
                if(cash(this).data("loading")){
                    app.showLoading(cash(this).data("loading"));
                }else{
                    app.showLoading();
                }               
                let htmlObject=this;
                if(pristine.validate()){
                     componentObject.onSubmit(this);
                }else{
                    let listError=pristine.getErrors();
                    let htmlList=cash("<ul></ul>")
                        .addClass("text-center");
                    for(let i=0;i<listError.length;i++){
                        htmlList.append("<li class='m-1'>"+listError[i].errors[0]+"</li>");
                    }
                    app.showWarning(cash("<div></div>").append(htmlList).html());
                    componentObject.onCancel(htmlObject);
                }                               
                return false;
            });
                      
        });        
    }
}
let formCari=new FormCari();    