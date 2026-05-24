import { Button } from "@/components/ui/button"
import {
  Card,
  CardAction,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Image } from "lucide-react"

function CardDemo() {
  return (
    <Card className="w-120 max-w-sm h-">
      <div className="image w-full flex items-center flex-col">
        <div className="h-20 w-20 bg-amber-100 rounded-full overflow-hidden">
           <img src="https://th.bing.com/th/id/OIP.WF2ASOBPwpq9r1CxEHdxcgHaHa?w=194&h=193&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="profile"></img>

        </div>

        <div className="name">Kongmeng</div>

      </div>
      <CardHeader>
        <div><span className="font-medium">Address :</span> Lorem, ipsum dolor.</div>
        <div><span className="font-medium">Email :</span> kongmeng123@gmail.com</div>
        <div><span className="font-medium">Phone number :</span>  020 78928459</div>
        <h2 className="text-lg font-bold">my skill</h2>
        <ul>
          <li>html</li>
          <li>css</li>
          <li>javascript</li>
          <li>react</li>
        </ul>
      </CardHeader>
      <CardContent>
        
      </CardContent>
      <CardFooter className="flex-col gap-2">
        
      </CardFooter>
    </Card>
  )
}

export default CardDemo

