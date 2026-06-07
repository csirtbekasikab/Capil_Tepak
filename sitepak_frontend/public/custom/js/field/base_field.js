class BaseField {
	constructor() {
		this.className = this.constructor.name;
		this.objectName = camelCase(this.className);
	}
	setData(idTag, value) {
		if (typeof value == "string" || typeof value == "number") {
			if (
				cash("#" + idTag).get(0).tagName == "SELECT" ||
				cash("#" + idTag).get(0).tagName == "INPUT"
			) {
				cash("#" + idTag).val(value);
			} else if (cash("#" + idTag).is("img")) {
				cash("#" + idTag).attr("src", value);
			} else {
				cash("#" + idTag).html(value);
			}
		} else {
			if (cash("#" + idTag).get(0).tagName == "SELECT") {
				if (typeof value[0] != "string" && typeof value[0] != "number") {
					cash("#" + idTag).html("");
					if (cash("#" + idTag).data("default")) {
						Object.entries(cash("#" + idTag).data("default")).forEach(
							(entry) => {
								let [key, value] = entry;
								let option = cash("<option></option>");
								option.attr("value", key);
								option.html(value);
								cash("#" + idTag).append(option);
							}
						);
					}
				}
				value.forEach((options) => {
					if (
						typeof options == "string" ||
						typeof options == "number" ||
						cash("#" + idTag).attr("multiple")
					) {
						cash("#" + idTag + " option[value='" + value + "']").attr(
							"selected",
							"selected"
						);
					} else {
						Object.entries(options).forEach((entry) => {
							let [key, value] = entry;
							let option = cash("<option></option>")
								.attr("value", key)
								.html(value);
							cash("#" + idTag).append(option);
						});
					}
				});
			}
		}
		if (cash("#" + idTag).data("valid")) {
			if (cash("#" + idTag).get(0).tagName == "INPUT") {
				cash("#" + idTag).attr("readonly", "readonly");
			} else if (cash("#" + idTag).get(0).tagName == "SELECT") {
				if (
					typeof cash("#" + idTag).val() == "string" ||
					typeof cash("#" + idTag).val() == "number"
				) {
					cash(
						"#" +
							idTag +
							" option:not([value='" +
							cash("#" + idTag).val() +
							"'])"
					).attr("disabled", "disabled");
				} else {
					let selectorOption = "#" + idTag + " option";
					cash("#" + idTag)
						.val()
						.forEach((nilai) => {
							selectorOption = selectorOption + ":not([value='" + nilai + "'])";
						});
					cash(selectorOption).attr("disabled", "disabled");
				}
			}
		}
	}
	resetData(objectHtml) {
		if (objectHtml.tagName == "INPUT") {
			cash(objectHtml).val("");
			if (cash(objectHtml).data("valid")) {
				cash(objectHtml).removeAttr("readonly");
			}
		} else if (objectHtml.tagName == "SELECT") {
			if (cash(objectHtml).data("default")) {
				cash(objectHtml).val(Object.keys(cash(objectHtml).data("default"))[0]);
			} else {
				cash(objectHtml).val(0);
			}
			if (cash(objectHtml).data("valid")) {
				cash("option", objectHtml).removeAttr("disabled");
			}
		} else {
			cash(objectHtml).html("");
		}
	}
}
var baseField = new BaseField();
