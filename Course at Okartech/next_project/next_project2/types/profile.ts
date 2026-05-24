export interface profileType {
    id: number,
    name: string,
    profileImg: string,
    backgroundImg: string,
    follower: number,
    following: number,
    descriptProfile: string,
    address: string,
    followerImgs: {
        id: number,
        image: string
    }[]
    
}