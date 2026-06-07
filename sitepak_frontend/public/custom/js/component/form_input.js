class FormInput extends BaseComponent {
	constructor() {
		super();
		let componentObject = this;
	}
	onAjax(idTag) {
		let componentObject = this;
		cash("#" + idTag + " form[data-component='" + this.objectName + "']").each(
			function () {
				/* let pristine = new Pristine(
					this,
					{
						classTo: "form-inline",
						errorClass: "has-error",
						errorTextParent: "tidak-ada",
					},
					false
				); */
				cash(this).on("submit", function (event) {
					event.preventDefault();
					cash("[type='submit']", this).attr("disabled", "disabled");
					app.showLoading();
					if (typeof this.prototype != "undefined") {
						if (typeof this.prototype.pristine != "undefined") {
							this.prototype.pristine.destroy();
						}
					} else {
						this.prototype = {};
					}
					this.prototype.pristine = new Pristine(
						this,
						{
							classTo: "form-inline",
							errorClass: "has-error",
							errorTextParent: "tidak-ada",
						},
						false
					);
					if (this.prototype.pristine.validate()) {
						let confirm = "Sudah Yakin Simpan";
						if (cash(this).data("confirm")) {
							confirm = cash(this).data("confirm");
						}
						app.showConfirm(cash(this).attr("id"), confirm);
					} else {
						let listError = this.prototype.pristine.getErrors();
						let htmlList = cash("<ul></ul>").addClass("text-center");
						for (let i = 0; i < listError.length; i++) {
							htmlList.append("<li class='mt-2'>" + listError[i].errors[0] + "</li>");
						}
						app.showWarning(cash("<div></div>").append(htmlList).html());
						componentObject.onCancel(this);
					}
					return false;
				});
			}
		);
	}
	async onConfirm(objectHtml) {
		let url = cash(objectHtml).attr("href");
		let htmlObject = objectHtml;
		let formData = new FormData(objectHtml);
		let methodForm = cash(objectHtml).attr("method");
		let actionForm = cash(objectHtml).attr("action");
		let result;
		try {
			result = await axios({
				method: methodForm,
				url: actionForm,
				data: formData,
			});
		} catch (err) {
			this.onError(htmlObject, err.response.data);
			return;
		}
		this.onSuccess(htmlObject, result.data);
	}
}
let formInput = new FormInput();
