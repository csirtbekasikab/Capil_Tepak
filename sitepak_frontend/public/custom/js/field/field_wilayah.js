class FieldWilayah extends BaseField{
    constructor(){
        super();
    }
    setData(idTag,value){
        super.setData(idTag,value);
        let map=cash("#"+idTag).data("map");
        cash("#"+idTag).trigger("change");
    }
}
var fieldWilayah=new FieldWilayah();