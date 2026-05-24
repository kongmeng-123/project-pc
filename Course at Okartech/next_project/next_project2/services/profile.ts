import { Items } from "@/types/Item";
import { profileType } from "@/types/profile";
import { userRes } from "@/types/users";
import { useState } from "react";
import { fetchData } from "./first_fectching_api";
import { user_fetching } from "./user_fetching";

export const profileDB = async (): Promise<profileType[]> => {
    const users = await user_fetching();
    const items = await fetchData();
    const profileData: profileType[] = [];

    for (let i = 0; i < users.results.length; i++) {
        const follower = Math.floor(Math.random() * 100);
        const following = Math.floor(Math.random() * 100);
        const followerImage = [];
        for (let j = 0; j < 5; j++) {
            const fImage = {
                id: j,
                image: users.results[j].picture.medium,
            };
            followerImage.push(fImage);
        }
        const data: profileType = {
            id: i,
            name: users.results[i].name.first,
            profileImg: users.results[i].picture.medium,
            backgroundImg: items[Math.floor(Math.random() * 10)].image,
            follower: follower,
            following: following,
            descriptProfile: items[i].description.slice(0, 20),
            address: "address",
            followerImgs: followerImage,
        };
        profileData.push(data)
    }
    return profileData
};
