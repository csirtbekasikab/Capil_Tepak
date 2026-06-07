class BackLink extends BaseComponent{
    constructor(){
        super();        
        let componentObject=this;
        cash(function () {            
            cash("body").on("click","[data-component='"+componentObject.objectName+"']",function(event){
                event.preventDefault();
                cash(this).attr("disabled",false);
                let htmlShow=cash(this).data("show");
                let htmlHide=cash(this).data("hidden");
                cash("#"+htmlShow).removeClass("hidden");
                cash("#"+htmlHide).addClass("hidden");                
                return false;    
            });
        });
    }    
}
let backLink=new BackLink();