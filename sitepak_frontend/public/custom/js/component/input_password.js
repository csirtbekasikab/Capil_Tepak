class InputPassword extends BaseComponent{
    constructor(){
        super();        
        let componentObject=this;
        cash(function () {            
            cash("body").on("click","div.show-password",function(event){
                let divParent=cash(this).parent();
                let inputThis=cash("input[data-component='"+componentObject.objectName+"']",divParent);
                inputThis.attr("type","password");
                cash("div.hide-password",divParent).removeClass("hidden");
                cash(this).addClass("hidden");
                inputThis.get(0).focus();
            });
            cash("body").on("click","div.hide-password",function(event){
                let divParent=cash(this).parent();
                let inputThis=cash("input[data-component='"+componentObject.objectName+"']",divParent);
                inputThis.attr("type","input");                
                cash("div.show-password",divParent).removeClass("hidden");
                cash(this).addClass("hidden");
                inputThis.get(0).focus();
            });
        });        
    }
    onAjax(idTag){
        let componentObject=this;
        cash("#"+idTag+" input[data-component='"+this.objectName+"']").each(function(){
            if(!cash(this).parent().hasClass("relative")){
                let wrapper=cash("<div></div>").addClass("relative");
                if(typeof cash(this).attr("data-class")!="undefined"){
                    wrapper.addClass(cash(this).attr("data-class"));
                }
                let tombolShow=cash("<div></div>").addClass("absolute inset-y-0 right-0 flex items-center px-2 hidden show-password").append(cash("<i></i>").attr("data-feather","eye"));
                let tombolHide=cash("<div></div>").addClass("absolute inset-y-0 right-0 flex items-center px-2 hide-password").append(cash("<i></i>").attr("data-feather","eye-off"));
                cash(this).wrap(wrapper);
                wrapper.append(tombolShow);
                wrapper.append(tombolHide);                                
            }    
        });    
    }        
}
let inputPassword=new InputPassword();