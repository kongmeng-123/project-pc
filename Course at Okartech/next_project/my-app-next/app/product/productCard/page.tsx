"use client";
import ProductCard, {Order} from "@/component/productCard";
import { useState } from "react";

interface Product{
    name: string
    price: number
}

function ShopPage () {
    // useState<Order[]> — array ຂອງ Order objects
    const [orders, setOrders] = useState<Order[]>([]);
    const [total, setTotal] = useState<number>(0);

    // ✅ parameter orderData ມີ type Order ຊັດເຈນ
    const handleBuy = (orderData: Order): void => {
        setOrders((prev) => [...prev, orderData]);
        setTotal((prev) => prev + orderData.amount);
        alert(`✅ ສັ່ງ ${orderData.product} ສຳເລັດ!`);
    };


    
    
    const products = [
        {
            id: 1,
            name: "banana",
            price: 3000
        },
        {
            id: 2,
            name: "mango",
            price: 8000
        },
        {
            id: 3,
            name: "papaya",
            price: 10000
        }
    ]




    return (
        <div >
            <h1>🛍️ ຮ້ານຂາຍຂອງ</h1>

            {/* TypeScript ກວດ: handleBuy ຕ້ອງ match type (order: Order) => void */}
            <div className="flex space-x-2 ">
                {/* <ProductCard productName="ກ້ວຍ" price={3000} onBuy={handleBuy} />
                <ProductCard productName="ໝາກມ່ວງ" price={8000} onBuy={handleBuy} /> */}


                {products.length > 0 && products.map((p: Product, index) => <div key ={ index }>
                    <ProductCard
                        productName={p.name}
                        price={p.price}
                        onBuy={handleBuy}
                    />
                    
                    
                </div>
                )}
            </div>

            <hr />
            <p>📦 Orders: {orders.length}</p>
            <p>💰 ລວມ: {total} ກີບ</p>

            {/* Render list ຂອງ orders */}
            {orders.map((order: Order, index: number) => (
                <p key={index}>
                    {order.product} — {order.amount} ກີບ
                </p>
            ))}
        </div>
    );
}

export default ShopPage;
