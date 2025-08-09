function tampilkanPersyaratan() {
    const select = document.getElementById("jenisSurat");
    const jenis = select.value;
    const container = document.getElementById("persyaratanContainer");
    const daftar = document.getElementById("daftarPersyaratan");
    const btnLanjut = document.getElementById("btnLanjut");

    daftar.innerHTML = "";
    btnLanjut.classList.add("disabled");
    btnLanjut.href = "#";

    if (jenis && dataPersyaratan[jenis]) {
        container.style.display = "block";
        dataPersyaratan[jenis].syarat.forEach((item) => {
            const li = document.createElement("li");
            li.textContent = item;
            daftar.appendChild(li);
        });

        if (routeMap[jenis]) {
            btnLanjut.href = routeMap[jenis];
            btnLanjut.classList.remove("disabled");
        }
    } else {
        container.style.display = "none";
    }
}