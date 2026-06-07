class ButtonCari extends BaseComponent{
    constructor(){
        super();
        let componentObject=this;
        cash(function(){
            cash("body").on("click","[data-component='"+componentObject.objectName+"']",async function(){
                let map=cash(this).data("map");
                let param=cash(this).data("param");
                let formData=new FormData();
                Object.entries(param).forEach((entry)=>{
                    let [key,value]=entry;
                    formData.append(key,cash("#"+value).val());
                });
                let htmlObject=this; 
                let methodForm="POST";
                let actionForm=cash(htmlObject).data("url");
                let result;
                cash(this).attr("disabled","disabled");
                if(cash(htmlObject).data("loading")){
                    app.showLoading(cash(htmlObject).data("loading"));
                }else{
                    app.showLoading();
                }                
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
            });
            cash("body").on("click","[data-component='buttonReset']",function(){
                if(cash(this).attr("id")){
                    cash("[data-sumber='"+cash(this).attr("id")+"']").each(function(){
                        let field=baseField;
                        if(cash(this).data("field")){
                            field=eval("("+cash(this).data("field")+")");
                        }
                        field.resetData(this);
                    });
                }
                cash(this).html("<i data-feather='eye' class='w-5 h-5'></i>");
                cash(this).removeClass("btn-warning")
                    .addClass("btn-primary")
                    .attr("data-component",componentObject.objectName);
                feather.replace({
                    "stroke-width": 1.5,
                });    
            });
        });        
    }
    onSuccess(objectHtml,response){
        super.onSuccess(objectHtml,response);
        cash(objectHtml).html("<i data-feather='repeat' class='w-5 h-5'></i>");
        cash(objectHtml).removeClass("btn-primary")
            .addClass("btn-warning");
        cash(objectHtml).attr("data-component","buttonReset");
        feather.replace({
            "stroke-width": 1.5,
        });             
    }
}
let buttonCari=new ButtonCari();