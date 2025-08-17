import { useEffect, useState } from "react";
import { IconChevronLeft, IconChevronRight } from "@tabler/icons-react";
import {
  ActionIcon,
  Checkbox,
  Combobox,
  Group,
  TextInput,
  Button,
  useCombobox,
} from "@mantine/core";
import classes from "./TransferList.module.scss";
import useApi from "@/hooks/useApi";
import { right } from "@popperjs/core";

function RenderList({ options, onTransfer, type }) {
  const combobox = useCombobox();
  const [value, setValue] = useState([]);
  const [search, setSearch] = useState("");

  const handleValueSelect = (val) =>
    setValue((current) =>
      current.includes(val)
        ? current.filter((v) => v !== val)
        : [...current, val],
    );

  const items = options
    .filter((item) => {
      return item.lesson_title
        .toLowerCase()
        .includes(search.toLowerCase().trim());
    })
    .map((item) => (
      <Combobox.Option
        value={item.id}
        key={item.id}
        active={value.includes(item.id)}
        onMouseOver={() => combobox.resetSelectedOption()}
      >
        <Group gap="sm">
          <Checkbox
            checked={value.includes(item.id)}
            onChange={() => {}}
            aria-hidden
            tabIndex={-1}
            style={{ pointerEvents: "none" }}
          />
          <span>{item.lesson_title}</span>
        </Group>
      </Combobox.Option>
    ));

  return (
    <div className={classes.renderList} data-type={type}>
      <Combobox store={combobox} onOptionSubmit={handleValueSelect}>
        <Combobox.EventsTarget>
          <Group wrap="nowrap" gap={0} className={classes.controls}>
            {type === "left" && (
              <>
                <TextInput
                  placeholder="Tìm kiếm"
                  classNames={{ input: classes.input }}
                  value={search}
                  onChange={(event) => {
                    setSearch(event.currentTarget.value);
                    combobox.updateSelectedOptionIndex();
                  }}
                />
                <ActionIcon
                  radius={0}
                  variant="default"
                  size={36}
                  className={classes.control}
                  onClick={() => {
                    console.log(">>>>>>>>>>> selected value", value);
                    onTransfer(value);
                    setValue([]);
                  }}
                >
                  <IconChevronRight className={classes.icon} />
                </ActionIcon>
              </>
            )}
            {type === "right" && (
              <>
                <ActionIcon
                  radius={0}
                  variant="default"
                  size={36}
                  className={classes.control}
                  onClick={() => {
                    console.log(">>>>>>>>>>> selected value", value);
                    onTransfer(value);
                    setValue([]);
                  }}
                >
                  <IconChevronLeft className={classes.icon} />
                </ActionIcon>
                <TextInput
                  placeholder="Tìm kiếm"
                  classNames={{ input: classes.input }}
                  value={search}
                  onChange={(event) => {
                    setSearch(event.currentTarget.value);
                    combobox.updateSelectedOptionIndex();
                  }}
                />
              </>
            )}
          </Group>
        </Combobox.EventsTarget>

        <div className={classes.list}>
          <Combobox.Options>
            {items.length > 0 ? (
              items
            ) : (
              <Combobox.Empty>Nothing found....</Combobox.Empty>
            )}
          </Combobox.Options>
        </div>
      </Combobox>
    </div>
  );
}

export default function LessonChosenForm({ onSubmit }) {
  const lessonApi = useApi();
  const [leftData, setLeftData] = useState([]);
  const [rightData, setRightData] = useState([]);

  const handleTransferLeftToRight = (options) => {
    const transferItems = leftData.filter((item) => options.includes(item.id));
    const newLeftData = leftData.filter((item) => !options.includes(item.id));
    const newRightData = [...rightData, ...transferItems];

    console.log(">>>>> transfer Items", transferItems);
    console.log(">>>>> transfer newLeftData", newLeftData);
    console.log(">>>>> transfer newRightData", newRightData);
    setLeftData(newLeftData);
    setRightData(newRightData);
  };

  const handleTransferRightToLeft = (options) => {
    const transferItems = rightData.filter((item) => options.includes(item.id));
    const newRightData = rightData.filter((item) => !options.includes(item.id));
    const newLeftData = [...leftData, ...transferItems];

    setLeftData(newLeftData);
    setRightData(newRightData);
  };

  const handleSubmit = () => {
    console.log(">>>>>>>> rightData", rightData);
    onSubmit(rightData);
  }

  useEffect(() => {
    const fetchLessons = async () => {
      const res = await lessonApi.get(
        "api.edu.edu_lessons.index",
        {},
        {
          setState: false,
        },
      );
      console.log(">>>>>>>>>>>>>>>> res", res);
      setLeftData(res.result);
    };
    fetchLessons();
  }, []);

  return (
    <div>
      <div className={classes.root}>
        <RenderList
          type="left"
          options={leftData}
          onTransfer={(options) => handleTransferLeftToRight(options)}
        />
        <RenderList
          type="right"
          options={rightData}
          onTransfer={(options) => handleTransferRightToLeft(options)}
        />
      </div>
      <Button color="blue" onClick={handleSubmit}>
        Đồng ý
      </Button>
    </div>
  );
}
