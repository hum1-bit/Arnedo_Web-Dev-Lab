let inventory = [
    { id:1, name:"Example", price:200.00, stock:200 },
];

function renderTable(){

    const tableBody = document.getElementById("tableBody");

    tableBody.innerHTML = "";

    inventory.forEach(item => {

        let stockDisplay = item.stock === 0
        ? '<span class="out">Out of Stock</span>'
        : item.stock;

        let row =   "<tr>" + "<td>" + item.id + "</td>" + "<td>" + item.name + "</td>" + 
                    "<td>$" + item.price + "</td>" + "<td>" + item.stock + "</td>" + "</tr>";

        tableBody.innerHTML += row;

    });
}

document.getElementById("productForm").addEventListener("submit", function(e) {

    e.preventDefault();

    let name = document.getElementById("name").value;
    let price = parseFloat(document.getElementById("price").value);
    let stock = parseInt(document.getElementById("stock").value);

    let newProduct = {
        id: inventory.length + 1,
        name,
        price,
        stock
    };

    inventory.push(newProduct);

    renderTable();

    this.reset();
});

renderTable();