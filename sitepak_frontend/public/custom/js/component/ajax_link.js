class AjaxLink extends BaseComponent{
    constructor(){
        super();        
        let componentObject=this;
        cash(function () {            
            cash("body").on("click","[data-component='"+componentObject.objectName+"']",async function(event){
                event.preventDefault();
                cash(this).attr("disabled","disabled");
                let url=cash(this).attr("href");
                let htmlObject=this;
                let opts={};
                if(cash(this).data("loading")){
                    app.showLoading(cash(this).data("loading"));
                    opts={"headers":{"X-Requested-With":"XMLHttpRequest"}};
                }else{
                    app.showLoading();
                }
                let result;                
                try {
                    result =await axios.get(url,opts);
                } catch (err) {
                    if(err.response){
                        componentObject.onError(htmlObject,err.response.data);
                    }else{
                        console.log(err);
                    }                    
                    return false;
                }
                componentObject.onSuccess(htmlObject,result.data);                
                return false;    
            });
        });
    }
    onSuccess(htmlObject,message){
        super.onSuccess(htmlObject,message);
        cash(htmlObject).removeAttr("disabled");
    }
}
let ajaxLink=new AjaxLink();