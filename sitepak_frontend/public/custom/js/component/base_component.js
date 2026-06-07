class BaseComponent{
    constructor(){
        this.className=this.constructor.name;
        this.objectName=camelCase(this.className);        
    }
    async onConfirm(objectHtml){
        cash(objectHtml,"[type='submit']").attr("disabled","disabled");
        if(cash(objectHtml).data("loading")){
            app.showLoading(cash(objectHtml).data("loading"));
        }else{
            app.showLoading();
        }
    }
    onCancel(objectHtml){
        if(objectHtml.tagName=="FORM"){
            cash("[type='submit']",objectHtml).removeAttr("disabled");
        }else if(objectHtml.tagName=="A"){
            cash(objectHtml).removeAttr("disabled");
        }        
        if(objectHtml.tagName=="FORM"){
            cash(objectHtml,"[type='submit']").removeAttr("disabled");
        }
        if(cash(objectHtml).data("loading")){
            app.hideLoading(cash(objectHtml).data("loading"));
        }else{
            app.hideLoading();
        }
    }
    onSuccess(objectHtml,response){        
        if(cash(objectHtml).data("target")){
            //console.log(response);           
            if(typeof response=="string"){
                cash("#"+cash(objectHtml).data("target")).html(response);
                cash("#"+cash(objectHtml).data("target")).removeClass("hidden");
                app.onAjax(cash(objectHtml).data("target"));
            }else{
                if(typeof response["message"]!="undefined"){
                    app.showSuccess(response["message"]);
                }
            }
        }else{
            if(typeof response["message"]!="undefined"){
                app.showSuccess(response["message"]);
                delete response["message"];
            }
            if(cash(objectHtml).data("map")){
                let map=cash(objectHtml).data("map");
                Object.entries(map).forEach(element => {
                    let [idTag,value]=element;
                    let field=baseField;
                    if(cash("#"+idTag).data("field")){
                        field=eval("("+cash("#"+idTag).data("field")+")");
                    }
                    if(typeof response[value]!="undefined"){
                        field.setData(idTag,response[value]);
                        if(cash(objectHtml).attr("id")){
                            cash("#"+idTag).attr("data-sumber",cash(objectHtml).attr("id"));
                        }
                    }                        
                });
            }else{
                Object.entries(response).forEach(element=>{
                    let [idTag,value]=element;
                    if(idTag!="js"){
                        let field=baseField;
                        let objectTarget=cash("#"+idTag);
                        if(objectTarget.length>0){
                            if(objectTarget.data("field")){
                                field=eval("("+cash("#"+idTag).data("field")+")");
                            }
                            field.setData(idTag,value);
                            if(cash(objectHtml).attr("id")){
                                cash("#"+idTag).attr("data-sumber",cash(objectHtml).attr("id"));
                            }
                        }                        
                    }
                });
            }
            if(typeof response["js"]!="undefined"){
                eval(response["js"]);
            }
        }
        if(cash(objectHtml).data("hidden")){
            cash("#"+cash(objectHtml).data("hidden")).addClass("hidden");            
        }
        let refresh=false;
        if(cash(objectHtml).data("refresh")){
            let objectRefresh=cash("#"+cash(objectHtml).data("refresh"));
            if(objectRefresh.length>0){
                if(objectRefresh.get(0).tagName=="FORM"){
                    objectRefresh.trigger("submit"); 
                }else if(objectRefresh.get(0).tagName=="A"){
                    objectRefresh.trigger("click");
                }
                refresh=true;
            }            
        }
        if(cash(objectHtml).data("loading")){
            app.hideLoading(cash(objectHtml).data("loading"));    
        }else if(!refresh){
            app.hideLoading();
        }
    }
    onError(objectHtml,response){
        if(objectHtml.tagName=="FORM"){
            cash("[type='submit']",objectHtml).removeAttr("disabled");
        }else{
            cash(objectHtml).removeAttr("disabled");
        }
        if(cash(objectHtml).data("target")){
            if(typeof response=="string"){
                app.showInLineWarning(cash(objectHtml).data("target"),response);                
            }else{
                if(typeof response["message"]!="undefined"){
                    app.showInLineWarning(cash(objectHtml).data("target"),response["message"]);
                }else{                    
                    app.showInLineWarning(cash(objectHtml).data("target"),JSON.stringify(response));
                }
                if(typeof response["js"]!="undefined"){
                    eval(response["js"]);
                }
            }
            cash("#"+cash(objectHtml).data("target")).removeClass("hidden");
        }else{
            if(typeof response=="string"){
                app.showWarning(response);
            }else{
                if(typeof response["message"]!="undefined"){
                    app.showWarning(response["message"]);
                }else{
                    app.showWarning(JSON.stringify(response));
                }
                if(typeof response["js"]!="undefined"){
                    eval(response["js"]);
                }
            }            
        }
        if(cash(objectHtml).data("loading")){
            app.hideLoading(cash(objectHtml).data("loading"));
        }else{
            app.hideLoading();
        }

    }
    onAjax(objectHtml){
        
    }    
}