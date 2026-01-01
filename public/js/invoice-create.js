document.addEventListener("alpine:init", () => {
  Alpine.data("invoiceCreate", () => ({
    records: {
      consumer_id: null,
      id: "",
      name: "",
      due_dates: null,
      amount: 0
    },
    products: [{ name: "", qty: null, price: null }],
    idGenerate(consumer_id) {
      // this.console(consumer_id);
      const date = Date.now();
      this.records = { ...this.records, consumer_id: consumer_id, id: date };
    },
    inputProduct(e, index) {
      const inputName = e.target.name;
      const inputValue = e.target.value;
      let products = JSON.parse(JSON.stringify(this.products));
      let item = products[index];
      item[inputName] = inputValue;
      products[index] = item;
      this.products = products;
      if (inputName === "price") {
        this.records = { ...this.records, amount: this.priceSum(products) };
      }
      // console.log(products);
    },
    addProduct() {
      this.products.push({ name: "", qty: 0, price: 0 });
    },
    delProduct(index) {
      let products = JSON.parse(JSON.stringify(this.products));
      products.splice(index, 1);
      // console.log(products);
      this.products = products;
    },
    rupiah(amount) {
      return new Intl.NumberFormat("id-ID", {
        currency: "IDR",
      }).format(amount);
    },
    priceSum(products) {
      const prices = products.map((row) =>
        parseFloat(row.price.split(".").join(""))
      );
      // console.log(prices);
      const sum = prices.reduce((a, b) => a + b, 0);
      return this.rupiah(sum);
    },
    async submitInvoice() {
      try {
        this.loading = true;
        const data = { ...this.records, products: [...this.products] };
        await postAxios("/invoices/store", data);
        // this.console(this.records.consumer_id);
        this.loading = false;
        this.records = { consumer_id: this.records.consumer_id, name: "", due_dates: null, amount: 0 };
        this.products = [{ name: "", qty: null, price: null }];
        this.idGenerate(this.records.consumer_id)
      } catch (error) {
        // console.log(error.response.data);
        this.errors = error.response.data;
        this.loading = false;
      }
    },
    console(data) {
      console.log(JSON.parse(JSON.stringify(data)));
    },
  }));
});
