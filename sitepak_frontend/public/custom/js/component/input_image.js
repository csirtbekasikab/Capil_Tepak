class InputImage extends BaseComponent{
    constructor(){
        super();
        let componentObject=this;
        cash(function(){
            cash("body").on("change","[data-component='"+componentObject.objectName+"']",function(){
                let target=cash(this).data("target");
                if(cash("#"+target).length>0){
                    let fileImage = imgInp.files;
                    if (fileImage) {
                        cash("#"+target).attr("src",URL.createObjectURL(fileImage));                        
                    }
                }    
            });
        });
    }    
}
let inputImage=new InputImage();