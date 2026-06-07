class ListAccess extends BaseComponent {
	constructor() {
		super();
		let componentObject = this;
	}
	onAjax(idTag) {
		let componentObject = this;
		cash("#" + idTag).on(
			"click",
			"[data-component='" + componentObject.objectName + "']",
			async function (e) {
				e.preventDefault();
				let expand = cash(this).attr("aria-expanded") === "true" ? false : true;
				let target = cash("#" + cash(this).data("target"));
				if (target.length > 0) {
					if (expand) {
						cash(this).attr("aria-expanded", "true");
						cash(this).attr("disabled", "disabled");
						let url = cash(this).attr("href");
						let htmlObject = this;
						let opts = {};
						if (target.html().length == 0) {
							if (cash(this).data("loading")) {
								app.showLoading(cash(this).data("loading"));
								opts = { headers: { "X-Requested-With": "XMLHttpRequest" } };
							} else {
								app.showLoading();
							}
							let result;
							try {
								result = await axios.get(url, opts);
							} catch (err) {
								if (err.response) {
									componentObject.onError(htmlObject, err.response.data);
								} else {
									console.log(err);
								}
								return false;
							}
							componentObject.onSuccess(htmlObject, result.data);
						} else {
							target.attr("aria-hidden", "undefined");
						}
					} else {
						cash(this).attr("aria-expanded", "false");
						target.attr("aria-hidden", "true");
					}
				}
				return false;
			}
		);
	}
	onSuccess(htmlObject, message) {
		super.onSuccess(htmlObject, message);
		cash(htmlObject).removeAttr("disabled");
		let target = cash("#" + cash(htmlObject).data("target"));
		if (target) {
			console.log(target);
			target.attr("aria-hidden", "undefined");
		}
	}
}
let listAccess = new ListAccess();
