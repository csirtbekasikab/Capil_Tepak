class FieldTail extends BaseField {
	constructor() {
		super();
		window.tailSelect2 = {};
	}
	setData(idTag, value) {
		if (typeof value == "object" || cash("#" + idTag).data("valid")) {
			tailSelect2[idTag].destroy();
			super.setData(idTag, value);
			this.newObject(cash("#" + idTag).get(0));
		}
	}
	onAjax(idTag) {
		let componentObject = this;
		cash("#" + idTag + " select[data-field='" + this.objectName + "']").each(
			function () {
				componentObject.newObject(this);
			}
		);
	}
	newObject(objectHtml) {
		let options = {
			plugins: {
				dropdown_input: {},
			},
		};
		let idSelect = cash(objectHtml).attr("id");
		if (cash(objectHtml).data("placeholder")) {
			options.placeholder = cash(objectHtml).data("placeholder");
		}
		if (cash(objectHtml).attr("class") !== undefined) {
			options.classNames = cash(objectHtml).attr("class");
		}
		if (cash(objectHtml).attr("multiple") !== undefined) {
			options = {
				...options,
				plugins: {
					...options.plugins,
					remove_button: {
						title: "Remove this item",
					},
				},
				persist: false,
				create: true,
			};
		}
		if (cash(objectHtml).data("component") == "dropdownWilayah") {
			/* options.onChange=function(value){
					cash("#"+idSelect).trigger("change");
				}; */
		}
		window.tailSelect2[idSelect] = new TomSelect(objectHtml, options);
	}
}
var fieldTail = new FieldTail();
