const inventoryManager = {
    inventory: [
        { id: 1, name: "Example Product", price: 200.00, stock: 200 },
        { id: 2, name: "Mechanical Keyboard", price: 85.50, stock: 15 },
        { id: 3, name: "Wireless Mouse", price: 40.00, stock: 0 },
        { id: 4, name: "HD Monitor", price: 150.00, stock: 8 },
        { id: 5, name: "Mousepad", price: 12.00, stock: 50 }
    ],

    renderTable: function() {
        const tableBody = document.getElementById("tableBody");
        tableBody.innerHTML = "";

        this.inventory.forEach(item => {
            
            let stockDisplay = item.stock === 0
                ? '<span class="out">Out of Stock</span>'
                : item.stock;

            let row = "<tr>" + 
                        "<td>" + item.id + "</td>" + 
                        "<td>" + item.name + "</td>" + 
                        "<td>$" + item.price.toFixed(2) + "</td>" + 
                        "<td>" + stockDisplay + "</td>" + 
                      "</tr>";

            tableBody.innerHTML += row;
        });
    },

    addProduct: function(name, price, stock) {
        let newProduct = {
            id: this.inventory.length + 1,
            name: name,
            price: price,
            stock: stock
        };

        this.inventory.push(newProduct);
        this.renderTable();
    }
};

document.getElementById("productForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let name = document.getElementById("name").value;
    let price = parseFloat(document.getElementById("price").value);
    let stock = parseInt(document.getElementById("stock").value);

    inventoryManager.addProduct(name, price, stock);

    this.reset();
});

inventoryManager.renderTable();