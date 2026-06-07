class FileResize extends HTMLInputElement{
	constructor() {
		super();
		this.setAttribute("type","file");
		this.setAttribute("accept","image/png, image/jpeg");
		this.changeListenerEnabled=true;
	}
	connectedCallback(){
		this.addEventListener("change",(e)=>{
			if (!this.changeListenerEnabled){
                //console.log('ignore onchange');
                return;
            }
			const file = e.target.files && e.target.files.length ? e.target.files[0] : null
			if(file){
				//console.log('mulai mengecilkan file:', file);
				let maxWidth=this.getAttribute("data-max-width");
				let maxHeight=this.getAttribute("data-max-height");
				let quality=this.getAttribute("data-quality");
				if(quality){
					quality=1;
				}
				const mimetype = file.type.split('/');
				const isImage = file.type.startsWith('image');
				if(!isImage){
					//console.log('No Resize');
                	return;
				}
				const that = this;
				const img = document.createElement('img');
				const canvas = document.createElement('canvas');
				const reader = new FileReader();
				reader.onload = function (e) {
					img.src = e.target.result
					img.onload = function () {
						var ctx = canvas.getContext('2d');
						ctx.drawImage(img, 0, 0);
						if (img.width < maxWidth && img.height < maxHeight) {
							// Resize not required
							return;
						}
						const ratio = Math.min(maxWidth / img.width, maxHeight / img.height);
						const width = Math.round(img.width * ratio);
						const height = Math.round(img.height * ratio);
						canvas.width = width;
						canvas.height = height;
						var ctx = canvas.getContext('2d');
						ctx.drawImage(img, 0, 0, width, height);
						canvas.toBlob(function (blob) {
							var resizedFile = new File([blob], 'resized_' + file.name, file);
							var dataTransfer = new DataTransfer();
							dataTransfer.items.add(resizedFile);
							// temporary disable event listener, change and restore
							that.changeListenerEnabled = false;
							that.files = dataTransfer.files;
							that.changeListenerEnabled = true;
							//console.log("Berhasil resize image: ",dataTransfer.files);
						}, 'image/jpeg', quality);
					}
				}
				reader.readAsDataURL(file);
			}
		});
	}	
}
customElements.define("file-resize",FileResize,{extends:"input"} ); 