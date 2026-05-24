// ✅  ກໍາຫນົດ type ຂອງ Order object
export interface Order {
  product: string
  amount: number
  time: string
}




// ✅ ກໍາຫນົດ Props ຂອງ BuyButton
interface BuyButtonProps {
  productName: string
  price: number
  // onBuy ຮັບ Order ແລ້ວ return void
  onBuy: (order: Order) => void
}




function ProductCard({ productName, price, onBuy }: BuyButtonProps) {
  const handleClick = (): void => {
    const order: Order = {
      product: productName,
      amount: price,
      time: new Date().toLocaleTimeString()
    }
    onBuy(order)   // ✅ ສົ່ງ Order — TypeScript ກວດໃຫ້
  }




  return (
    <div className="bg-amber-200 p-4 mt-3 rounded-2xl">
      <h3>{productName}</h3>
      <p>{price} ກີບ</p>
      <button onClick={handleClick} className="h-10 w-20 bg-green-200 rounded-lg">🛒 ສັ່ງຊື້</button>
    </div>
  )
}

export default ProductCard