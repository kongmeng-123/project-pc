"use client";

import * as React from "react";
import { motion } from "framer-motion";
import { Navbar } from "@/components/navbar";
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Separator } from "@/components/ui/separator";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { ArrowRight, ExternalLink, Mail, Terminal, Code, Palette, Smartphone, Globe, Phone } from "lucide-react";

export default function Home() {
  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: { staggerChildren: 0.1 },
    },
  };

  const itemVariants = {
    hidden: { y: 20, opacity: 0 },
    visible: { y: 0, opacity: 1 },
  };

  return (
    <div className="flex min-h-screen flex-col bg-background text-foreground">
      <Navbar />

      <main className="flex-1">
        {/* Hero Section */}
        <section className="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden">
          {/* Background gradient effects */}
          <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-primary/20 rounded-full blur-[120px] -z-10 opacity-50 dark:opacity-30" />

          <div className="container mx-auto px-4">
            <motion.div
              initial={{ opacity: 0, y: 30 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.8 }}
              className="flex flex-col items-center text-center max-w-3xl mx-auto gap-6"
            >
              <Badge variant="secondary" className="px-4 py-1.5 rounded-full text-sm font-medium">
                Available for new opportunities
              </Badge>
              <h1 className="text-5xl md:text-7xl font-extrabold tracking-tight">
                Hi, I'm <span className="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-600">Kongmeng</span>
              </h1>
              <p className="text-xl md:text-2xl text-muted-foreground font-light max-w-2xl leading-relaxed">
                A passionate Full-Stack Developer crafting beautiful, modern, and engaging web experiences.
              </p>

              <div className="flex items-center gap-4 mt-8">
                <a
                  href="#projects"
                  className="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-11 px-8 rounded-full shadow-lg hover:shadow-primary/25"
                >
                  View My Work
                  <ArrowRight className="ml-2 h-4 w-4" />
                </a>
                <a
                  href="#contact"
                  className="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-11 px-8 rounded-full"
                >
                  Contact Me
                </a>
              </div>
            </motion.div>
          </div>
        </section>

        {/* About Section */}
        <section id="about" className="py-20 bg-muted/30">
          <div className="container mx-auto px-4">
            <motion.div
              initial="hidden"
              whileInView="visible"
              viewport={{ once: true, margin: "-100px" }}
              variants={containerVariants}
              className="max-w-4xl mx-auto"
            >
              <div className="flex flex-col md:flex-row gap-12 items-center">
                <motion.div variants={itemVariants} className="md:w-1/3 flex justify-center">
                  <div className="relative">
                    <div className="absolute inset-0 bg-gradient-to-tr from-primary to-blue-500 rounded-full blur-2xl opacity-40"></div>
                    <Avatar className="w-48 h-48 border-4 border-background shadow-xl">
                      <AvatarImage src="https://github.com/shadcn.png" alt="@porthao" />
                      <AvatarFallback className="text-4xl">PH</AvatarFallback>
                    </Avatar>
                  </div>
                </motion.div>

                <motion.div variants={itemVariants} className="md:w-2/3 space-y-6">
                  <h2 className="text-3xl font-bold tracking-tight">About Me</h2>
                  <Separator className="w-12 h-1 bg-primary rounded-full" />
                  <p className="text-lg text-muted-foreground leading-relaxed">
                    I'm a dedicated developer who loves building products that solve real-world problems. With expertise in the modern web stack, I focus on creating scalable architectures, intuitive user interfaces, and ensuring the best possible performance.
                  </p>
                  <p className="text-lg text-muted-foreground leading-relaxed">
                    When I'm not coding, you can find me exploring new technologies, contributing to open-source projects, or sharing my knowledge with the developer community.
                  </p>
                </motion.div>
              </div>
            </motion.div>
          </div>
        </section>

        {/* Skills Section */}
        <section id="skills" className="py-24">
          <div className="container mx-auto px-4 max-w-5xl">
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.5 }}
              className="text-center mb-16"
            >
              <h2 className="text-3xl font-bold tracking-tight mb-4">Core Competencies</h2>
              <Separator className="w-16 h-1 bg-primary mx-auto rounded-full mb-6" />
              <p className="text-muted-foreground max-w-2xl mx-auto text-lg">
                Technologies and tools I work with to build exceptional digital experiences.
              </p>
            </motion.div>

            <motion.div
              initial="hidden"
              whileInView="visible"
              viewport={{ once: true }}
              variants={containerVariants}
              className="grid grid-cols-1 md:grid-cols-3 gap-8"
            >
              <motion.div variants={itemVariants} className="group relative">
                <div className="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                <Card className="relative h-full border-muted/50 bg-background/50 backdrop-blur-sm">
                  <CardHeader>
                    <Globe className="w-10 h-10 text-cyan-500 mb-4" />
                    <CardTitle>Frontend</CardTitle>
                    <CardDescription>Building intuitive, dynamic, and responsive user interfaces.</CardDescription>
                  </CardHeader>
                  <CardContent className="flex flex-wrap gap-2">
                    {["React", "Next.js", "TypeScript", "Tailwind CSS", "Framer Motion", "Shadcn UI"].map((skill) => (
                      <Badge key={skill} variant="secondary">{skill}</Badge>
                    ))}
                  </CardContent>
                </Card>
              </motion.div>

              <motion.div variants={itemVariants} className="group relative">
                <div className="absolute -inset-0.5 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                <Card className="relative h-full border-muted/50 bg-background/50 backdrop-blur-sm">
                  <CardHeader>
                    <Terminal className="w-10 h-10 text-emerald-500 mb-4" />
                    <CardTitle>Backend</CardTitle>
                    <CardDescription>Designing robust APIs, schemas, and managing databases.</CardDescription>
                  </CardHeader>
                  <CardContent className="flex flex-wrap gap-2">
                    {["Node.js", "Express", "NestJS", "PostgreSQL", "MongoDB", "Prisma", "GraphQL"].map((skill) => (
                      <Badge key={skill} variant="secondary">{skill}</Badge>
                    ))}
                  </CardContent>
                </Card>
              </motion.div>

              <motion.div variants={itemVariants} className="group relative">
                <div className="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                <Card className="relative h-full border-muted/50 bg-background/50 backdrop-blur-sm">
                  <CardHeader>
                    <Smartphone className="w-10 h-10 text-purple-500 mb-4" />
                    <CardTitle>Tools & Others</CardTitle>
                    <CardDescription>Ensuring quality, deployment, and seamless DX.</CardDescription>
                  </CardHeader>
                  <CardContent className="flex flex-wrap gap-2">
                    {["Git", "Docker", "AWS", "Vercel", "Jest", "CI/CD", "Figma"].map((skill) => (
                      <Badge key={skill} variant="secondary">{skill}</Badge>
                    ))}
                  </CardContent>
                </Card>
              </motion.div>
            </motion.div>
          </div>
        </section>

        {/* Projects Section */}
        <section id="projects" className="py-24 bg-muted/30">
          <div className="container mx-auto px-4 max-w-6xl">
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.5 }}
              className="text-center mb-16"
            >
              <h2 className="text-3xl font-bold tracking-tight mb-4">Featured Projects</h2>
              <Separator className="w-16 h-1 bg-primary mx-auto rounded-full mb-6" />
              <p className="text-muted-foreground max-w-2xl mx-auto text-lg">
                Here are some of the recent projects I've worked on.
              </p>
            </motion.div>

            <motion.div
              initial="hidden"
              whileInView="visible"
              viewport={{ once: true }}
              variants={containerVariants}
              className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"
            >
              {[
                {
                  title: "E-Commerce Platform",
                  desc: "A full-stack e-commerce platform built with Next.js, Prisma, and Stripe integration.",
                  tags: ["Next.js", "Tailwind", "Stripe", "Prisma"],
                },
                {
                  title: "Task Management App",
                  desc: "A collaborative Kanban board featuring real-time updates and drag-n-drop.",
                  tags: ["React", "Socket.io", "Node", "MongoDB"],
                },
                {
                  title: "AI Chat Interface",
                  desc: "Modern AI chat client using vector databases and streamed completions.",
                  tags: ["TypeScript", "OpenAI", "Pinecone", "Next.js"],
                },
              ].map((project, idx) => (
                <motion.div key={idx} variants={itemVariants}>
                  <Card className="h-full flex flex-col overflow-hidden border-border/50 hover:border-primary/50 transition-colors duration-300">
                    <div className="h-48 bg-gradient-to-br from-muted to-muted/50 border-b flex items-center justify-center relative group">
                      <Code className="w-12 h-12 text-muted-foreground/30 group-hover:scale-110 transition-transform duration-300" />
                      <div className="absolute inset-0 bg-background/80 backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4">
                        <button className="bg-primary hover:bg-primary/90 text-primary-foreground p-3 rounded-full shadow-lg transition-transform hover:scale-105">
                          <ExternalLink className="w-5 h-5" />
                        </button>
                        <button className="bg-background text-foreground hover:bg-accent p-3 rounded-full shadow-lg border transition-transform hover:scale-105">
                          <Globe className="w-5 h-5" />
                        </button>
                      </div>
                    </div>
                    <CardHeader>
                      <CardTitle>{project.title}</CardTitle>
                      <CardDescription className="line-clamp-2 mt-2">{project.desc}</CardDescription>
                    </CardHeader>
                    <CardFooter className="mt-auto flex flex-wrap gap-2 pt-0 pb-6">
                      {project.tags.map((tag) => (
                        <Badge key={tag} variant="outline" className="bg-background/50">
                          {tag}
                        </Badge>
                      ))}
                    </CardFooter>
                  </Card>
                </motion.div>
              ))}
            </motion.div>
          </div>
        </section>

        {/* Contact Section */}
        <section id="contact" className="py-24">
          <div className="container mx-auto px-4 max-w-4xl">
            <motion.div
              initial={{ opacity: 0, scale: 0.95 }}
              whileInView={{ opacity: 1, scale: 1 }}
              viewport={{ once: true }}
              transition={{ duration: 0.5 }}
            >
              <Card className="bg-primary text-primary-foreground overflow-hidden relative">
                <div className="absolute top-0 right-0 p-12 opacity-10 pointer-events-none">
                  <Terminal className="w-64 h-64 -rotate-12" />
                </div>
                <CardHeader className="text-center pb-2 pt-12 relative z-10">
                  <CardTitle className="text-4xl font-bold tracking-tight mb-2">Let's Work Together</CardTitle>
                  <CardDescription className="text-primary-foreground/80 text-lg">
                    I'm currently looking for new opportunities. Whether you have a question or just want to say hi, I'll try my best to get back to you!
                  </CardDescription>
                </CardHeader>
                <CardContent className="flex flex-col sm:flex-row flex-wrap justify-center gap-4 py-8 relative z-10">
                  <a
                    href="tel:+1234567890"
                    className="inline-flex items-center justify-center rounded-full text-sm font-medium transition-all bg-background text-primary hover:bg-background/90 h-12 px-6 shadow-md hover:shadow-xl hover:-translate-y-1"
                  >
                    <Phone className="mr-2 h-4 w-4" />
                    +856 20 77 776 666
                  </a>
                  <a
                    href="mailto:your.email@gmail.com"
                    className="inline-flex items-center justify-center rounded-full text-sm font-medium transition-all bg-background text-primary hover:bg-background/90 h-12 px-6 shadow-md hover:shadow-xl hover:-translate-y-1"
                  >
                    <Mail className="mr-2 h-4 w-4" />
                    Gmail
                  </a>
                  <a
                    href="https://facebook.com/yourprofile"
                    target="_blank"
                    className="inline-flex items-center justify-center rounded-full text-sm font-medium transition-all bg-[#1877F2] text-white hover:bg-[#1877F2]/90 h-12 px-6 shadow-md hover:shadow-xl hover:-translate-y-1"
                  >
                    <svg className="mr-2 h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" /></svg>
                    Facebook
                  </a>
                  <a
                    href="https://t.me/yourusername"
                    target="_blank"
                    className="inline-flex items-center justify-center rounded-full text-sm font-medium transition-all bg-[#2AABEE] text-white hover:bg-[#2AABEE]/90 h-12 px-6 shadow-md hover:shadow-xl hover:-translate-y-1"
                  >
                    <svg className="mr-2 h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.94z" /></svg>
                    Telegram
                  </a>
                  <a
                    href="https://line.me/ti/p/yourlineid"
                    target="_blank"
                    className="inline-flex items-center justify-center rounded-full text-sm font-medium transition-all bg-[#00C300] text-white hover:bg-[#00C300]/90 h-12 px-6 shadow-md hover:shadow-xl hover:-translate-y-1"
                  >
                    <svg className="mr-2 h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 10.304c0-5.369-5.383-9.738-12-9.738-6.616 0-12 4.369-12 9.738 0 4.814 4.269 8.846 10.036 9.608.391.084.922.258 1.057.592.122.303.04.777.019 1.082-.028.375-.133 1.311-.161 1.579-.04.417.202.622.569.458.261-.118 1.487-.698 2.627-1.378 1.042-.622 3.824-2.483 5.323-3.957 2.919-2.825 4.53-5.275 4.53-7.984zM8.342 13.33H5.732c-.366 0-.662-.296-.662-.662V6.444c0-.366.296-.662.662-.662h2.61c.366 0 .662.296.662.662v5.562h1.948c.366 0 .662.296.662.662v.662c0 .366-.296.662-.662.662H8.342zm5.834 0h-1.68c-.366 0-.662-.296-.662-.662V6.444c0-.366.296-.662.662-.662h1.68c.366 0 .662.296.662.662v6.224c0 .366-.296.662-.662.662zm4.187 0h-1.68c-.366 0-.662-.296-.662-.662V9.018l-2.454 3.737c-.074.12-.178.218-.303.284-.121.058-.255.088-.39.088h-.105c-.366 0-.662-.296-.662-.662V6.444c0-.366.296-.662.662-.662h1.68c.366 0 .662.296.662.662v3.65l2.454-3.737c.106-.17.26-.297.443-.356.126-.04.26-.047.387-.019h.105c.366 0 .662.296.662.662v6.224c0 .366-.296.662-.662.662z" /></svg>
                    Line
                  </a>
                </CardContent>
              </Card>
            </motion.div>
          </div>
        </section>
      </main>

      <footer className="border-t py-12 bg-muted/20">
        <div className="container mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-6">
          <div className="flex items-center gap-2">
            <Code className="w-6 h-6 text-primary" />
            <span className="font-semibold text-lg tracking-tight">Porthao.</span>
          </div>

          <div className="flex items-center space-x-6 text-muted-foreground">
            <a href="#" className="hover:text-foreground transition-colors"><Globe className="w-5 h-5" /></a>
            <a href="#" className="hover:text-foreground transition-colors"><Mail className="w-5 h-5" /></a>
          </div>

          <p className="text-sm text-muted-foreground">
            © {new Date().getFullYear()} Porthao. All rights reserved.
          </p>
        </div>
      </footer>
    </div>
  );
}
