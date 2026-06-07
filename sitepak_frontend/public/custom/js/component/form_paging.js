class FormPaging extends FormCari{
    constructor(){
        super();
        let componentObject=this;
        cash(function(){
            cash("body").on("click","a[data-paging='prev']",function(event){
                event.preventDefault();
                let objectWrap=this.parentNode;
                let pageObject=cash("input[data-paging='page']",objectWrap);                
                let currentPage=parseInt(pageObject.val());
                pageObject.val(currentPage-1);
                let formObject=objectWrap.closest("[data-component='formPaging']");                
                cash(formObject).trigger("submit");
            });
            cash("body").on("click","a[data-paging='next']",function(event){
                event.preventDefault();
                let objectWrap=this.parentNode;
                let pageObject=cash("input[data-paging='page']",objectWrap);                
                let currentPage=parseInt(pageObject.val());
                pageObject.val(currentPage+1);
                let formObject=objectWrap.closest("[data-component='formPaging']");                                
                cash(formObject).trigger("submit");
            });
        });
    }
    /*onAjax(idTag){
        super.onAjax(idTag);
        console.log("kepanggil "+idTag);
    }*/
}
let formPaging=new FormPaging();