function searchProduct() {
    let q = document.getElementById("search").value;

    fetch("search.php?query=" + q)
        .then((res) => res.text())
        .then((data) => {
            document.getElementById("result").innerHTML = data;
        });
}