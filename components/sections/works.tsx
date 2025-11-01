"use client"

import type React from "react"

import { motion } from "framer-motion"
import { useInView } from "react-intersection-observer"
import Image from "next/image"
import { useRef, useState } from "react"

const worksData = [
  {
    id: 1,
    title: "E-Commerce Platform",
    description: "ユーザー中心の設計で、地域産品をグローバルに販売するプラットフォーム",
    tech: ["React", "Next.js", "Tailwind", "Stripe"],
    image: "/ecommerce-dashboard.png",
  },
  {
    id: 2,
    title: "Regional Community App",
    description: "地域コミュニティをつなぐモバイルアプリ。イベント管理とユーザーエンゲージメント",
    tech: ["React Native", "Firebase", "TypeScript", "Figma"],
    image: "/mobile-app-community-interface.jpg",
  },
  {
    id: 3,
    title: "Tourism Website",
    description: "千葉の観光情報を配信する高速なWebサイト。SEO最適化とローカルSEO対応",
    tech: ["Next.js", "Tailwind CSS", "Vercel", "MDX"],
    image: "/tourism-website-beautiful-landscape.jpg",
  },
]

export default function Works() {
  const { ref, inView } = useInView({
    threshold: 0.1,
    triggerOnce: true,
  })

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.2,
      },
    },
  }

  const itemVariants = {
    hidden: { opacity: 0, y: 40 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.7, ease: "easeOut" },
    },
  }

  return (
    <section ref={ref} id="works" className="w-full py-20 px-4 bg-white">
      <div className="max-w-6xl mx-auto">
        <motion.h2
          initial={{ opacity: 0, y: 20 }}
          animate={inView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6 }}
          className="text-4xl font-bold mb-12 font-space-grotesk text-foreground text-center"
        >
          WORKS
        </motion.h2>

        <motion.div
          variants={containerVariants}
          initial="hidden"
          animate={inView ? "visible" : "hidden"}
          className="grid md:grid-cols-2 lg:grid-cols-3 gap-8"
        >
          {worksData.map((work) => (
            <WorkCard key={work.id} work={work} variants={itemVariants} />
          ))}
        </motion.div>
      </div>
    </section>
  )
}

function WorkCard({ work, variants }: { work: (typeof worksData)[0]; variants: any }) {
  const cardRef = useRef<HTMLDivElement>(null)
  const [rotation, setRotation] = useState({ x: 0, y: 0 })

  const handleMouseMove = (e: React.MouseEvent<HTMLDivElement>) => {
    if (!cardRef.current) return

    const rect = cardRef.current.getBoundingClientRect()
    const x = e.clientX - rect.left
    const y = e.clientY - rect.top

    const centerX = rect.width / 2
    const centerY = rect.height / 2

    const rotateX = (y - centerY) / 15
    const rotateY = (centerX - x) / 15

    setRotation({ x: rotateX, y: rotateY })
  }

  const handleMouseLeave = () => {
    setRotation({ x: 0, y: 0 })
  }

  return (
    <motion.div
      ref={cardRef}
      variants={variants}
      onMouseMove={handleMouseMove}
      onMouseLeave={handleMouseLeave}
      animate={{
        rotateX: rotation.x,
        rotateY: rotation.y,
      }}
      transition={{ type: "spring", stiffness: 400, damping: 60 }}
      style={{
        transformStyle: "preserve-3d",
      }}
      whileHover={{
        boxShadow: "0 0 40px rgba(59, 179, 195, 0.3), 0 20px 50px rgba(59, 179, 195, 0.2)",
      }}
      className="bg-white rounded-lg overflow-hidden border border-border hover:border-primary/50 transition-all cursor-pointer perspective"
    >
      <div className="relative h-48 overflow-hidden bg-muted">
        <Image
          src={work.image || "/placeholder.svg"}
          alt={work.title}
          fill
          className="object-cover hover:scale-110 transition-transform duration-500"
        />
      </div>
      <div className="p-6">
        <h3 className="text-xl font-bold mb-2 font-space-grotesk text-foreground">{work.title}</h3>
        <p className="text-sm text-muted-foreground mb-4 font-noto-sans-jp">{work.description}</p>
        <div className="flex flex-wrap gap-2">
          {work.tech.map((t) => (
            <motion.span
              key={t}
              whileHover={{ y: -3, boxShadow: "0 5px 15px rgba(59, 179, 195, 0.3)" }}
              className="px-3 py-1 text-xs rounded-full bg-primary/10 text-primary font-semibold font-space-grotesk transition-all"
            >
              {t}
            </motion.span>
          ))}
        </div>
      </div>
    </motion.div>
  )
}
