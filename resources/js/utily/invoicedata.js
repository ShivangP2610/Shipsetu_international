let invoiceData = null;

export default {
  set(data) {
    invoiceData = data;
  },
  get() {
    return invoiceData;
  },
  clear() {
    invoiceData = null;
  }
};
