function searchProduct() {
    let input = document.getElementById("search").value;

    fetch("search.php?query=" + input)
        .then((res) => res.text())
        .then((data) => {
            document.getElementById("result").innerHTML = data;
        });
}