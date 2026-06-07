class ConfirmLink extends BaseComponent{
    constructor(){
        super();
        let componentObject=this;
        cash(function () {            
            cash("body").on("click","[data-component='"+componentObject.objectName+"']",function(event){
                event.preventDefault();
                cash(this).attr("disabled","disabled");
                let url=cash(this).attr("href");
                let htmlObject=this;
                let opts={};
                let confirm="Apakah Data Ini Mau Dihapus?";
                if(cash(this).data("confirm")){
                    confirm=cash(this).data("confirm");
                }                            
                app.showConfirm(cash(this).attr("id"),confirm);                                
                return false;    
            });
        });
    }    
    async onConfirm(objectHtml){
        let url=cash(objectHtml).attr("href");
        let htmlObject=objectHtml;        
        let opts={};
        if(cash(objectHtml).data("loading")){
            app.showLoading(cash(objectHtml).data("loading"));
            opts={"headers":{"X-Requested-With":"XMLHttpRequest"}};
        }else{
            app.showLoading();
        }
        let result;
        try {
            result =await axios.get(url,opts);
        } catch (err) {
            if(err.response){
                this.onError(htmlObject,err.response.data);
            }else{
                console.log(err);
            }                    
            return false;
        }
        this.onSuccess(htmlObject,result.data);   
    }
}
let confirmLink=new ConfirmLink();   