class MenuLink extends AjaxLink{
    onSuccess(htmlObject,message){
        super.onSuccess(htmlObject,message);
        let url=cash(htmlObject).attr("href");
        //console.log(url);
        cash(".menu--active").removeClass("menu--active");
        cash(".menu-parent a[href='"+url+"']").each(function(){
			cash(this).addClass("menu--active");
        });
        cash(".side-menu--active").removeClass("side-menu--active");
        cash(".menu-ortu a[href='"+url+"']").each(function(){
			cash(this).addClass("side-menu--active");
        });
    }
}
let menuLink=new MenuLink();